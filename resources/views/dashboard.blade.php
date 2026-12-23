@php
    $roleView = in_array($currentRole ?? auth()->user()?->role, ['admin', 'auditor', 'opd', 'executive'], true)
        ? ($currentRole ?? auth()->user()?->role)
        : 'opd';
@endphp
@include("dashboard.{$roleView}")
