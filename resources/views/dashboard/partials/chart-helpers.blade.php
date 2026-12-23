<script>
    window.DashHelpers = (function () {
        const instances = {};

        function startClock(elementId = 'dashClock') {
            function tick() {
                const now = new Date();
                const el = document.getElementById(elementId);
                if (el) {
                    el.textContent = now.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }) + ' WIB';
                }
            }
            tick();
            setInterval(tick, 1000);
        }

        function getThemeColors() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                gridColor: isDark ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.8)',
                textColor: isDark ? '#94a3b8' : '#475569',
                cardBg: isDark ? '#1e293b' : '#ffffff',
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            };
        }

        function mountChart(canvasId, configBuilder) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return null;
            if (instances[canvasId]) {
                instances[canvasId].destroy();
            }
            const colors = getThemeColors();
            const config = configBuilder(colors);
            instances[canvasId] = new Chart(canvas.getContext('2d'), config);
            return instances[canvasId];
        }

        return { startClock, getThemeColors, mountChart };
    })();
</script>
