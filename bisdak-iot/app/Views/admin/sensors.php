<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .sensor-hub {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .aurora {
        position: absolute;
        border-radius: 9999px;
        filter: blur(50px);
        opacity: 0.24;
        pointer-events: none;
    }

    .panel-card {
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .rise-in {
        animation: riseIn 420ms ease-out both;
    }

    @keyframes riseIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="sensor-hub relative overflow-hidden rounded-3xl p-3 sm:p-5 bg-gradient-to-br from-slate-50 via-emerald-50/50 to-amber-50/40">
    <div class="aurora w-40 h-40 -top-10 -left-4 bg-emerald-400"></div>
    <div class="aurora w-56 h-56 -bottom-14 right-1/4 bg-teal-400"></div>
    <div class="aurora w-44 h-44 top-16 -right-10 bg-amber-300"></div>

    <!-- Hero Header -->
    <div class="relative mb-5 rounded-2xl overflow-hidden bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-800 text-white panel-card rise-in">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.18),transparent_40%),radial-gradient(circle_at_85%_0%,rgba(16,185,129,0.35),transparent_45%)]"></div>
        <div class="relative px-5 py-5 sm:px-7 sm:py-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase tracking-[0.22em] font-bold text-emerald-200">Smart Inventory Stream</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">Load Cell Monitoring Center</h1>
                <p class="text-sm text-slate-200 mt-1">Track live shelf weight, stock health, and device heartbeat in one place.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <span id="connectionBadge" class="flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-bold bg-white/15 border border-white/20 text-slate-100 backdrop-blur-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 animate-pulse"></span> Connecting...
                </span>
                <button onclick="refreshSensors()" class="flex items-center gap-1.5 px-4 py-2.5 bg-white text-slate-900 hover:bg-emerald-50 text-xs font-bold uppercase rounded-xl transition-colors shadow">
                    <span class="material-symbols-outlined text-sm">refresh</span> Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">

        <div class="rounded-2xl p-5 text-white relative overflow-hidden panel-card rise-in bg-gradient-to-br from-emerald-600 to-emerald-500" style="animation-delay:80ms;">
            <div class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-white/15"></div>
            <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Active Sensors</p>
            <p id="kpiActive" class="text-3xl font-extrabold leading-none">-</p>
            <div class="flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-white/70 text-base">sensors</span>
                <p id="kpiActiveSub" class="text-emerald-100 text-xs">Loading...</p>
            </div>
        </div>

        <div class="rounded-2xl p-5 text-white relative overflow-hidden panel-card rise-in bg-gradient-to-br from-cyan-600 to-sky-500" style="animation-delay:150ms;">
            <div class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-white/15"></div>
            <p class="text-cyan-100 text-[11px] font-bold uppercase tracking-widest mb-1">Avg Fill Level</p>
            <p id="kpiFill" class="text-3xl font-extrabold leading-none">-</p>
            <div class="flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-white/70 text-base">data_usage</span>
                <p id="kpiFillSub" class="text-cyan-100 text-xs">Loading...</p>
            </div>
        </div>

        <div class="rounded-2xl p-5 text-white relative overflow-hidden panel-card rise-in bg-gradient-to-br from-amber-500 to-orange-500" style="animation-delay:220ms;">
            <div class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-white/15"></div>
            <p class="text-amber-100 text-[11px] font-bold uppercase tracking-widest mb-1">Low Stock Alerts</p>
            <p id="kpiAlerts" class="text-3xl font-extrabold leading-none">-</p>
            <div class="flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-white/70 text-base">warning</span>
                <p id="kpiAlertsSub" class="text-amber-100 text-xs">Loading...</p>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        <!-- Sensor Cards -->
        <div class="lg:col-span-2 flex flex-col gap-4">

            <div class="bg-white/95 backdrop-blur rounded-2xl panel-card overflow-hidden rise-in" style="animation-delay:260ms;">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-lg">scale</span>
                        <h3 class="text-sm font-bold text-slate-900">Weight Sensors</h3>
                    </div>
                    <span id="lastUpdated" class="text-[11px] text-slate-400">-</span>
                </div>

                <div id="sensorList" class="divide-y divide-slate-100 min-h-[230px]">
                    <div class="flex flex-col gap-3 p-5">
                        <?php for ($i = 0; $i < 3; $i++): ?>
                        <div class="animate-pulse flex items-center gap-4">
                            <div class="w-11 h-11 rounded-xl bg-slate-100 flex-shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 bg-slate-100 rounded w-1/3"></div>
                                <div class="h-2 bg-slate-100 rounded w-1/2"></div>
                                <div class="h-2 bg-slate-100 rounded w-full"></div>
                            </div>
                            <div class="space-y-2 text-right">
                                <div class="h-4 bg-slate-100 rounded w-16"></div>
                                <div class="h-2 bg-slate-100 rounded w-12"></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 backdrop-blur rounded-2xl panel-card overflow-hidden rise-in" style="animation-delay:300ms;">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-lg">show_chart</span>
                        <h3 class="text-sm font-bold text-slate-900">Weight Trend</h3>
                    </div>
                    <span class="text-[11px] text-slate-400">Last 20 readings</span>
                </div>
                <div class="px-4 py-4" style="height:220px;position:relative">
                    <canvas id="weightChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="flex flex-col gap-4">

            <div class="bg-white/95 backdrop-blur rounded-2xl panel-card overflow-hidden rise-in" style="animation-delay:340ms;">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-slate-100">
                    <span class="material-symbols-outlined text-slate-400 text-lg">developer_board</span>
                    <h3 class="text-sm font-bold text-slate-900">ESP32 Status</h3>
                </div>
                <div class="px-5 py-4 space-y-3.5 text-[13px]">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">Connection</span>
                        <span id="arduinoStatus" class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-500">Unknown</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">Serial Port</span>
                        <span class="text-xs font-bold text-slate-900">COM6</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">Baud Rate</span>
                        <span class="text-xs font-bold text-slate-900">9600</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">Poll Interval</span>
                        <span class="text-xs font-bold text-slate-900">20 sec</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">Last Ping</span>
                        <span id="lastPing" class="text-xs font-bold text-slate-900">-</span>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 backdrop-blur rounded-2xl panel-card overflow-hidden rise-in" style="animation-delay:380ms;">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-slate-100">
                    <span class="material-symbols-outlined text-slate-400 text-lg">history</span>
                    <h3 class="text-sm font-bold text-slate-900">Event Log</h3>
                </div>
                <div id="eventLog" class="divide-y divide-slate-100 max-h-[240px] overflow-y-auto">
                    <div class="flex flex-col items-center justify-center py-8 text-slate-300 gap-1">
                        <span class="material-symbols-outlined text-3xl">history_toggle_off</span>
                        <p class="text-xs text-slate-400">No events yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const POLL_INTERVAL = 20000;
    const API_URL       = window.location.href.replace(/\?.*$/, '').replace(/\/$/, '') + '/live';
    const LOW_THRESHOLD = 20;
    const CRITICAL_THRESHOLD = 5;

    let weightChart = null;
    const trendLabels = [];
    const trendDatasets = {};
    const events = [];
    const eventCooldown = {};
    let latestSensors = [];

    function initChart() {
        const ctx = document.getElementById('weightChart');
        if (!ctx) return;
        weightChart = new Chart(ctx, {
            type: 'line',
            data: { labels: trendLabels, datasets: [] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: { ticks: { font: { size: 10 }, color: '#64748b' }, grid: { color: '#eef2f7' } },
                    y: { ticks: { font: { size: 10 }, color: '#64748b' }, grid: { color: '#eef2f7' }, beginAtZero: true }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#334155',
                            font: { size: 11, weight: 600 },
                            boxWidth: 10,
                            usePointStyle: true,
                            pointStyle: 'circle',
                        },
                    },
                },
                animation: false,
            }
        });
    }

    const CHART_COLORS = ['#10b981','#f59e0b','#60a5fa','#a78bfa','#f87171','#34d399'];

    function updateChart(sensors) {
        if (!weightChart) return;
        const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        trendLabels.push(now);
        if (trendLabels.length > 20) trendLabels.shift();

        sensors.forEach((s, i) => {
            if (!trendDatasets[s.id]) {
                trendDatasets[s.id] = [];
                weightChart.data.datasets.push({
                    label: s.label,
                    data: trendDatasets[s.id],
                    borderColor: CHART_COLORS[i % CHART_COLORS.length],
                    backgroundColor: CHART_COLORS[i % CHART_COLORS.length] + '18',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.4,
                    fill: false,
                });
            }
            trendDatasets[s.id].push(s.online ? parseFloat(s.weight) : null);
            if (trendDatasets[s.id].length > 20) trendDatasets[s.id].shift();
        });

        weightChart.update('none');
    }

    function fillPct(weight, maxWeight) {
        if (!maxWeight || maxWeight <= 0) return 0;
        return Math.min(100, Math.round((weight / maxWeight) * 100));
    }

    function getStockLevel(sensor) {
        const direct = Number(sensor.stocks);
        if (Number.isFinite(direct) && direct >= 0) return direct;
        const weight = Number(sensor.weight);
        if (!Number.isFinite(weight) || weight < 0) return 0;
        // Fallback for legacy payloads: 3g per stock unit.
        return weight / 3;
    }

    function statusColor(pct, online, stocks) {
        if (!online) return { bar: 'bg-slate-300', text: 'text-slate-400', badge: 'bg-slate-100 text-slate-500', label: 'Offline' };
        const stockValue = Number(stocks);
        if (Number.isFinite(stockValue)) {
            if (stockValue <= 0) return { bar: 'bg-red-500', text: 'text-red-600', badge: 'bg-red-50 text-red-700', label: 'Empty' };
            if (stockValue <= 1) return { bar: 'bg-amber-400', text: 'text-amber-600', badge: 'bg-amber-50 text-amber-700', label: 'Low' };
        }
        if (pct <= CRITICAL_THRESHOLD)  return { bar: 'bg-red-500', text: 'text-red-600', badge: 'bg-red-50 text-red-700', label: 'Empty' };
        if (pct <= LOW_THRESHOLD)   return { bar: 'bg-amber-400', text: 'text-amber-600', badge: 'bg-amber-50 text-amber-700', label: 'Low' };
        return { bar: 'bg-emerald-500', text: 'text-emerald-600', badge: 'bg-emerald-50 text-emerald-700', label: 'Good' };
    }

    function renderSensors(sensors) {
        const list = document.getElementById('sensorList');
        if (!sensors.length) {
            list.innerHTML = `<div class="flex flex-col items-center justify-center py-12 text-slate-300 gap-2">
                <span class="material-symbols-outlined text-5xl">sensors_off</span>
                <p class="text-sm text-slate-400">No sensors connected</p>
            </div>`;
            return;
        }

        list.innerHTML = sensors.map(s => {
            const stocks = getStockLevel(s);
            const pctRaw = fillPct(s.weight, s.max_weight);
            const pct = s.online && stocks > 0 ? Math.max(1, pctRaw) : pctRaw;
            const sc   = statusColor(pct, s.online, stocks);
            const wDisp = s.online ? parseFloat(s.weight).toFixed(2) + ' g' : '--';
            const stockDisp = s.online ? stocks.toFixed(1) + ' pcs' : '--';
            return `
            <div class="flex items-center gap-4 px-5 py-4 hover:bg-slate-50 transition-colors rise-in">
                <div class="w-11 h-11 rounded-xl bg-emerald-100/70 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-emerald-500 text-xl">scale</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <p class="text-sm font-bold text-slate-900">${escHtml(s.label)}</p>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full ${sc.badge}">${sc.label}</span>
                    </div>
                    <p class="text-xs text-slate-400 mb-2">${escHtml(s.product || 'No product linked')} &middot; Last: ${escHtml(s.last_seen || '-')}</p>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="${sc.bar} h-2 rounded-full transition-all duration-700" style="width:${pct}%"></div>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 flex-shrink-0 w-8 text-right">${pct}%</span>
                    </div>
                </div>
                <div class="text-right flex-shrink-0 pl-2">
                    <p class="text-base font-extrabold ${sc.text}">${wDisp}</p>
                    <p class="text-[11px] font-semibold text-slate-600">Stock: ${stockDisp}</p>
                    <p class="text-[10px] text-slate-400">${escHtml(s.max_weight ? 'Max ' + s.max_weight + ' g' : '')}</p>
                </div>
            </div>`;
        }).join('');
    }

    function renderKPIs(sensors) {
        const online = sensors.filter(s => s.online);
        const fills  = online.map(s => {
            const stocks = getStockLevel(s);
            const pctRaw = fillPct(s.weight, s.max_weight);
            return stocks > 0 ? Math.max(1, pctRaw) : pctRaw;
        });
        const avg    = fills.length ? Math.round(fills.reduce((a,b) => a+b, 0) / fills.length) : 0;
        const alerts = online.filter(s => {
            const stocks = getStockLevel(s);
            const pctRaw = fillPct(s.weight, s.max_weight);
            const pct = stocks > 0 ? Math.max(1, pctRaw) : pctRaw;
            const label = statusColor(pct, true, stocks).label;
            return label === 'Low' || label === 'Empty';
        }).length;

        document.getElementById('kpiActive').textContent    = online.length;
        document.getElementById('kpiActiveSub').textContent = `of ${sensors.length} sensor${sensors.length !== 1 ? 's' : ''} online`;
        document.getElementById('kpiFill').textContent      = avg + '%';
        document.getElementById('kpiFillSub').textContent   = 'across active sensors';
        document.getElementById('kpiAlerts').textContent    = alerts;
        document.getElementById('kpiAlertsSub').textContent = alerts === 1 ? '1 sensor needs attention' : `${alerts} sensors need attention`;
    }

    function setConnectionBadge(state) {
        const el = document.getElementById('connectionBadge');
        const states = {
            live:       ['bg-emerald-400/25 border border-emerald-300/30 text-emerald-50', 'bg-emerald-300', 'Live'],
            polling:    ['bg-sky-400/25 border border-sky-300/30 text-sky-50', 'bg-sky-300 animate-pulse', 'Polling...'],
            offline:    ['bg-red-500/25 border border-red-300/30 text-red-100', 'bg-red-300', 'Offline'],
            connecting: ['bg-white/15 border border-white/25 text-slate-100', 'bg-slate-300 animate-pulse', 'Connecting...'],
        };
        const [bg, dot, label] = states[state] || states.connecting;
        el.className = `flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold ${bg}`;
        el.innerHTML = `<span class="w-2 h-2 rounded-full ${dot}"></span> ${label}`;
    }

    function logEvent(msg, type = 'info', dedupeMs = 25000) {
        const key = `${type}:${msg}`;
        const nowTs = Date.now();
        if (eventCooldown[key] && nowTs - eventCooldown[key] < dedupeMs) {
            return;
        }
        eventCooldown[key] = nowTs;

        const colors = { info: 'text-sky-500', warn: 'text-amber-600', error: 'text-red-500', ok: 'text-emerald-600' };
        const icons  = { info: 'info', warn: 'warning', error: 'error', ok: 'check_circle' };
        const now    = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        events.unshift({ msg, type, now });
        if (events.length > 50) events.pop();

        const log = document.getElementById('eventLog');
        log.innerHTML = events.map(e => `
            <div class="flex items-start gap-2 px-4 py-2.5">
                <span class="material-symbols-outlined text-sm ${colors[e.type]} flex-shrink-0 mt-0.5">${icons[e.type]}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-slate-900 font-medium leading-snug">${escHtml(e.msg)}</p>
                    <p class="text-[10px] text-slate-400">${e.now}</p>
                </div>
            </div>`).join('');
    }

    async function fetchSensors() {
        setConnectionBadge('polling');
        try {
            const res = await fetch(API_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            latestSensors = json.sensors || [];
            const onlineCount = latestSensors.filter(s => s.online).length;

            document.getElementById('lastUpdated').textContent = 'Updated ' + new Date().toLocaleTimeString();
            document.getElementById('lastPing').textContent    = new Date().toLocaleTimeString();
            if (onlineCount > 0) {
                document.getElementById('arduinoStatus').className = 'text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700';
                document.getElementById('arduinoStatus').textContent = 'Connected';
                setConnectionBadge('live');
            } else {
                document.getElementById('arduinoStatus').className = 'text-[11px] font-bold px-2.5 py-1 rounded-full bg-red-100 text-red-600';
                document.getElementById('arduinoStatus').textContent = 'Disconnected';
                setConnectionBadge('offline');
            }

            renderSensors(latestSensors);
            renderKPIs(latestSensors);
            updateChart(latestSensors);

            latestSensors.forEach(s => {
                const stocks = getStockLevel(s);
                const pctRaw = fillPct(s.weight, s.max_weight);
                const pct = stocks > 0 ? Math.max(1, pctRaw) : pctRaw;
                const state = statusColor(pct, s.online, stocks).label;
                if (!s.online) logEvent(`${s.label} is offline`, 'error');
                else if (state === 'Empty') logEvent(`${s.label} is critically low (${pct}%)`, 'error');
                else if (state === 'Low')  logEvent(`${s.label} is low (${pct}%)`, 'warn');
            });

        } catch (err) {
            setConnectionBadge('offline');
            latestSensors = [];
            document.getElementById('arduinoStatus').className = 'text-[11px] font-bold px-2.5 py-1 rounded-full bg-red-100 text-red-600';
            document.getElementById('arduinoStatus').textContent = 'No Data';
            logEvent('Failed to reach sensor API: ' + err.message, 'error');

            renderSensors([]);
            document.getElementById('kpiActive').textContent    = '0';
            document.getElementById('kpiActiveSub').textContent = 'No sensors responding';
            document.getElementById('kpiFill').textContent      = '-';
            document.getElementById('kpiFillSub').textContent   = 'N/A';
            document.getElementById('kpiAlerts').textContent    = '-';
            document.getElementById('kpiAlertsSub').textContent = 'Unable to determine';
        }
    }

    function escHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    window.refreshSensors = fetchSensors;

    initChart();
    fetchSensors();
    setInterval(fetchSensors, POLL_INTERVAL);
})();
</script>

<?= $this->endSection() ?>
