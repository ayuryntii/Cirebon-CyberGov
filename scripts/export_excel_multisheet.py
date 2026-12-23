import sys
import json
import os
import re
import openpyxl
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.utils import get_column_letter

SAFE_EXPORT_FILENAME_RE = re.compile(r'^[A-Za-z0-9._-]+$')


def _get_export_temp_dir():
    base_dir = os.path.realpath(
        os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'storage', 'app', 'temp')
    )
    os.makedirs(base_dir, exist_ok=True)
    return base_dir


def _resolve_safe_temp_path(raw_path, allowed_ext):
    base_dir = _get_export_temp_dir()
    raw_str = str(raw_path).strip()
    if '/' in raw_str or '\\' in raw_str or '..' in raw_str:
        raise ValueError("Invalid path separator or traversal sequence")
    if not raw_str or not SAFE_EXPORT_FILENAME_RE.fullmatch(raw_str):
        raise ValueError("Invalid export filename")
    if not raw_str.lower().endswith(allowed_ext):
        raise ValueError("Invalid file extension")
    resolved = os.path.realpath(os.path.join(base_dir, raw_str))
    if not resolved.startswith(base_dir + os.sep):
        raise ValueError("Path outside allowed export directory")
    return resolved


def create_multisheet_excel(json_path, output_xlsx_path, target_dept_code=None):
    safe_json_path = _resolve_safe_temp_path(json_path, '.json')
    safe_output_path = _resolve_safe_temp_path(output_xlsx_path, '.xlsx')

    with open(safe_json_path, 'r', encoding='utf-8') as f:
        data = json.load(f)

    wb = openpyxl.Workbook()
    # Remove default sheet
    wb.remove(wb.active)

    # Styles
    navy_header_fill = PatternFill(start_color="1E3A8A", end_color="1E3A8A", fill_type="solid")
    sub_header_fill = PatternFill(start_color="0284C7", end_color="0284C7", fill_type="solid")
    summary_fill = PatternFill(start_color="F1F5F9", end_color="F1F5F9", fill_type="solid")
    accent_green_fill = PatternFill(start_color="DCFCE7", end_color="DCFCE7", fill_type="solid")
    accent_red_fill = PatternFill(start_color="FEE2E2", end_color="FEE2E2", fill_type="solid")

    font_title = Font(name="Calibri", size=13, bold=True, color="1E3A8A")
    font_subtitle = Font(name="Calibri", size=10, italic=True, color="475569")
    font_header = Font(name="Calibri", size=10, bold=True, color="FFFFFF")
    font_data = Font(name="Calibri", size=10)
    font_bold = Font(name="Calibri", size=10, bold=True)
    font_small = Font(name="Calibri", size=9)

    thin_border_side = Side(border_style="thin", color="CBD5E1")
    border_all = Border(left=thin_border_side, right=thin_border_side, top=thin_border_side, bottom=thin_border_side)
    thick_bottom = Border(left=thin_border_side, right=thin_border_side, top=thin_border_side, bottom=Side(border_style="medium", color="1E3A8A"))

    align_center = Alignment(horizontal="center", vertical="center", wrap_text=True)
    align_left = Alignment(horizontal="left", vertical="center")
    align_right = Alignment(horizontal="right", vertical="center")

    headers = [
        "No",
        "Nama Pegawai",
        "Bidang",
        "Perangkat",
        "Sistem Operasi",
        "Password Login",
        "OS Original",
        "OS Terupdate",
        "Sinkronisasi waktu",
        "Terinstall Antivirus dsb",
        "Antivirus Terupdate",
        "Tidak menaruh Password Login pada meja dll",
        "Meja bersih dari dokumen penting/rahasia",
        "Terdapat CCTV",
        "Terdapat APAR",
        "Terdapat Akses di pintu",
        "Kepemilikan",
        "Skor Kepatuhan (%)",
        "Status Risiko"
    ]

    # Pre-group top-level checklists by department_code if present
    global_checklists = data.get('checklists', [])
    checklists_by_dept = {}
    for chk in global_checklists:
        code = str(chk.get('department_code', '')).upper()
        if code not in checklists_by_dept:
            checklists_by_dept[code] = []
        checklists_by_dept[code].append(chk)

    # Filter departments if single department requested
    departments = data.get('departments', [])
    if target_dept_code:
        departments = [d for d in departments if d.get('code', '').upper() == target_dept_code.upper()]

    # 1. Sheet Pembagian Tim & Jadwal (only if exporting all)
    if not target_dept_code and ('teams' in data or 'schedules' in data):
        ws_tim = wb.create_sheet(title="Pembagian Tim")
        ws_tim.views.sheetView[0].showGridLines = True

        ws_tim.cell(row=2, column=2, value="TIM TANGGAP INSIDEN SIBER (TTIS) DISKOMINFO").font = font_title
        ws_tim.cell(row=3, column=2, value="Pembagian Regu & Jadwal Patroli Siber OPD").font = font_subtitle

        # Teams table
        row_cur = 5
        teams_data = data.get('teams', {})
        t_names = list(teams_data.keys())

        ws_tim.cell(row=row_cur, column=2, value="PEMBAGIAN REGU AUDITOR").font = font_bold
        row_cur += 1

        for col_idx, t_name in enumerate(t_names, start=2):
            c = ws_tim.cell(row=row_cur, column=col_idx, value=t_name)
            c.font = font_header
            c.fill = navy_header_fill
            c.alignment = align_center
            c.border = border_all

        max_members = max([len(m) for m in teams_data.values()]) if teams_data else 0
        for m_idx in range(max_members):
            row_cur += 1
            for col_idx, t_name in enumerate(t_names, start=2):
                members = teams_data.get(t_name, [])
                val = members[m_idx] if m_idx < len(members) else ""
                c = ws_tim.cell(row=row_cur, column=col_idx, value=val)
                c.font = font_data
                c.alignment = align_center
                c.border = border_all

        # Schedules table
        row_cur += 3
        ws_tim.cell(row=row_cur, column=2, value="JADWAL PATROLI SIBER KE OPD").font = font_bold
        row_cur += 1

        sched_headers = ["NO", "TANGGAL", "HARI", "DINAS / OPD SASARAN", "TIM PELAKSANA", "STATUS"]
        for c_idx, h_text in enumerate(sched_headers, start=2):
            c = ws_tim.cell(row=row_cur, column=c_idx, value=h_text)
            c.font = font_header
            c.fill = sub_header_fill
            c.alignment = align_center
            c.border = border_all

        schedules = data.get('schedules', [])
        for s_idx, s in enumerate(schedules, start=1):
            row_cur += 1
            row_vals = [
                s_idx,
                s.get('date_label', ''),
                s.get('day_name', ''),
                s.get('department_name', s.get('department_code', '')),
                s.get('pic_team', ''),
                s.get('status', 'Terjadwal')
            ]
            for c_idx, val in enumerate(row_vals, start=2):
                c = ws_tim.cell(row=row_cur, column=c_idx, value=val)
                c.font = font_data
                c.alignment = align_center if c_idx in [2, 3, 4, 6, 7] else align_left
                c.border = border_all

        # Adjust columns width for ws_tim
        for col in ws_tim.columns:
            max_len = max([len(str(cell.value or '')) for cell in col])
            col_letter = get_column_letter(col[0].column)
            ws_tim.column_dimensions[col_letter].width = max(max_len + 4, 12)

    # 2. Separate Sheet for each Department
    for dept in departments:
        dept_code = dept.get('code', 'OPD').upper()
        sheet_title = dept_code[:30] # Excel sheet name max 31 chars
        ws = wb.create_sheet(title=sheet_title)
        ws.views.sheetView[0].showGridLines = True

        dept_name = dept.get('name', sheet_title)
        # Checklists can be inside dept['checklists'] OR in global checklists_by_dept
        checklists = dept.get('checklists', [])
        if not checklists and dept_code in checklists_by_dept:
            checklists = checklists_by_dept[dept_code]

        # Header Titles
        ws.cell(row=1, column=1, value=f"FORM CHECKLIST PATROLI SIBER TTIS DISKOMINFO").font = font_title
        ws.cell(row=2, column=1, value=f"Perangkat Daerah: {dept_name} ({dept_code}) | Alamat: {dept.get('address', '-')} | Kontak: {dept.get('phone', '-')}").font = font_subtitle

        # Table Header
        header_row = 4
        ws.row_dimensions[header_row].height = 28

        for col_idx, h_text in enumerate(headers, start=1):
            c = ws.cell(row=header_row, column=col_idx, value=h_text)
            c.font = font_header
            c.fill = navy_header_fill
            c.alignment = align_center
            c.border = border_all

        # Data Rows
        row_idx = header_row + 1
        for num, item in enumerate(checklists, start=1):
            ws.row_dimensions[row_idx].height = 20
            row_data = [
                num,
                item.get('employee_name', ''),
                item.get('field_unit', ''),
                item.get('device_type', 'PC'),
                item.get('os_name', 'Windows'),
                "Ya" if item.get('has_login_password') else "Tidak",
                "Ya" if item.get('is_os_original') else "Tidak",
                "Ya" if item.get('is_os_updated') else "Tidak",
                "Ya" if item.get('is_time_synced') else "Tidak",
                "Ya" if item.get('has_antivirus') else "Tidak",
                "Ya" if item.get('is_antivirus_updated') else "Tidak",
                "Ya" if item.get('no_password_on_desk') else "Tidak",
                "Ya" if item.get('desk_clean_of_secret_docs') else "Tidak",
                "Ya" if item.get('has_cctv') else "Tidak",
                "Ya" if item.get('has_apar') else "Tidak",
                "Ya" if item.get('has_door_access') else "Tidak",
                item.get('device_ownership', 'Kantor'),
                float(item.get('compliance_score', 0)),
                item.get('risk_level', 'Sedang')
            ]

            for col_idx, val in enumerate(row_data, start=1):
                c = ws.cell(row=row_idx, column=col_idx, value=val)
                c.font = font_data
                c.border = border_all

                # Alignment
                if col_idx in [1, 4, 17, 18, 19]:
                    c.alignment = align_center
                elif col_idx in range(6, 17):
                    c.alignment = align_center
                    if val == "Ya":
                        c.font = Font(name="Calibri", size=10, color="047857", bold=True)
                    else:
                        c.font = Font(name="Calibri", size=10, color="B91C1C", bold=True)
                else:
                    c.alignment = align_left

            row_idx += 1

        # Summary Rows at the bottom (Formulas and Recap)
        last_data_row = row_idx - 1
        if checklists:
            # Row COUNTIF YA
            row_ya = row_idx
            ws.cell(row=row_ya, column=2, value="TOTAL TEMUAN 'YA' (MEMENUHI)").font = font_bold
            ws.cell(row=row_ya, column=2).alignment = align_left
            for col_idx in range(6, 17):
                col_let = get_column_letter(col_idx)
                c = ws.cell(row=row_ya, column=col_idx, value=f'=COUNTIF({col_let}{header_row+1}:{col_let}{last_data_row}, "Ya")')
                c.font = font_bold
                c.fill = summary_fill
                c.alignment = align_center
                c.border = border_all
            ws.row_dimensions[row_ya].height = 20

            # Row COUNTIF TIDAK
            row_tidak = row_idx + 1
            ws.cell(row=row_tidak, column=2, value="TOTAL TEMUAN 'TIDAK' (BELUM MEMENUHI)").font = font_bold
            ws.cell(row=row_tidak, column=2).alignment = align_left
            for col_idx in range(6, 17):
                col_let = get_column_letter(col_idx)
                c = ws.cell(row=row_tidak, column=col_idx, value=f'=COUNTIF({col_let}{header_row+1}:{col_let}{last_data_row}, "Tidak")')
                c.font = font_bold
                c.fill = summary_fill
                c.alignment = align_center
                c.border = border_all
            ws.row_dimensions[row_tidak].height = 20

            # Department Average Compliance
            row_avg = row_idx + 2
            ws.cell(row=row_avg, column=2, value="RATA-RATA KEPATUHAN DINAS").font = font_bold
            score_let = get_column_letter(18)
            c_avg = ws.cell(row=row_avg, column=18, value=f'=AVERAGE({score_let}{header_row+1}:{score_let}{last_data_row})')
            c_avg.font = Font(name="Calibri", size=11, bold=True, color="1E3A8A")
            c_avg.fill = accent_green_fill
            c_avg.alignment = align_center
            c_avg.border = thick_bottom
            c_avg.number_format = '0.0"%"'
            ws.row_dimensions[row_avg].height = 22

        # Auto-adjust column widths
        for col in ws.columns:
            max_len = 0
            for cell in col:
                val_str = str(cell.value or '')
                if cell.row in [1, 2]:
                    continue
                max_len = max(max_len, len(val_str))
            col_letter = get_column_letter(col[0].column)
            ws.column_dimensions[col_letter].width = max(max_len + 4, 11)

        # Set specific widths for important columns
        ws.column_dimensions['A'].width = 6   # No
        ws.column_dimensions['B'].width = 24  # Nama Pegawai
        ws.column_dimensions['C'].width = 20  # Bidang
        ws.column_dimensions['D'].width = 12  # Perangkat
        ws.column_dimensions['E'].width = 15  # OS
        for c in range(6, 17):
            ws.column_dimensions[get_column_letter(c)].width = 14
        ws.column_dimensions['Q'].width = 13  # Kepemilikan
        ws.column_dimensions['R'].width = 20  # Skor Kepatuhan
        ws.column_dimensions['S'].width = 15  # Status Risiko

    wb.save(safe_output_path)
    print(f"Excel workbook successfully created at: {safe_output_path}")

if __name__ == '__main__':
    if len(sys.argv) < 3:
        print("Usage: python export_excel_multisheet.py <json_input_path> <output_xlsx_path> [target_dept_code]")
        sys.exit(1)

    json_path = sys.argv[1]
    output_xlsx = sys.argv[2]
    target_code = sys.argv[3] if len(sys.argv) > 3 and sys.argv[3].strip() != '' else None

    create_multisheet_excel(json_path, output_xlsx, target_code)
