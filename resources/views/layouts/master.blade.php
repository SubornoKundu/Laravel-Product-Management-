<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Dashboard') — ProductApp</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w: 260px;
            --topbar-h: 64px;
            --bg-root:    #040C18;
            --bg-sidebar: #060E1F;
            --bg-card:    rgba(10,20,42,0.75);
            --bg-input:   rgba(4,12,28,0.8);
            --bg-hover:   rgba(99,102,241,0.07);
            --accent:       #6366F1;
            --accent-dark:  #4F46E5;
            --accent-light: #818CF8;
            --cyan:         #06B6D4;
            --purple:       #A855F7;
            --grad: linear-gradient(135deg,#6366F1,#8B5CF6,#06B6D4);
            --grad-soft: linear-gradient(135deg,rgba(99,102,241,0.15),rgba(6,182,212,0.08));
            --text-1: #EEF2FF;
            --text-2: #94A3B8;
            --text-3: #475569;
            --border:       rgba(99,102,241,0.12);
            --border-hover: rgba(99,102,241,0.35);
            --success: #10B981;
            --warning: #F59E0B;
            --danger:  #EF4444;
            --info:    #06B6D4;
            --shadow:      0 4px 24px rgba(0,0,0,0.5);
            --shadow-glow: 0 0 40px rgba(99,102,241,0.18);
            --shadow-card: 0 2px 16px rgba(0,0,0,0.45);
            --r:  10px;
            --r2: 14px;
            --t:  0.25s cubic-bezier(.4,0,.2,1);
        }

        html, body { height: 100%; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-root);
            color: var(--text-1);
            font-size: 14px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 10% 5%,  rgba(99,102,241,0.08) 0%,transparent 60%),
                radial-gradient(ellipse 60% 40% at 90% 90%, rgba(6,182,212,0.06)  0%,transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        /* LAYOUT */
        #app-wrapper { display:flex; min-height:100vh; position:relative; z-index:1; }
        #main-wrapper { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-height:100vh; transition:margin-left var(--t); }
        #page-content { flex:1; padding:28px 28px 40px; }

        /* SIDEBAR */
        #sidebar {
            position:fixed; top:0; left:0;
            width:var(--sidebar-w); height:100vh;
            background:var(--bg-sidebar);
            border-right:1px solid var(--border);
            display:flex; flex-direction:column;
            z-index:1050;
            transition:transform var(--t);
            overflow:hidden;
        }
        #sidebar::before {
            content:''; position:absolute; top:-80px; left:-80px;
            width:280px; height:280px;
            background:radial-gradient(circle,rgba(99,102,241,0.12) 0%,transparent 70%);
            pointer-events:none;
        }
        .sidebar-brand {
            display:flex; align-items:center; gap:12px;
            padding:22px 20px;
            border-bottom:1px solid var(--border);
            text-decoration:none;
        }
        .sidebar-brand-icon {
            width:38px; height:38px;
            background:var(--grad); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            font-size:16px; color:#fff; flex-shrink:0;
            box-shadow:0 0 20px rgba(99,102,241,0.4);
        }
        .sidebar-brand-text { font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:16px; color:var(--text-1); line-height:1.2; }
        .sidebar-brand-text span { display:block; font-size:10px; font-weight:400; color:var(--text-3); letter-spacing:.05em; text-transform:uppercase; }
        .sidebar-nav { flex:1; overflow-y:auto; padding:16px 12px; }
        .sidebar-nav::-webkit-scrollbar { width:3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background:var(--border); border-radius:3px; }
        .nav-section-label { font-size:10px; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:var(--text-3); padding:12px 10px 6px; }
        .nav-item { list-style:none; margin-bottom:2px; }
        .nav-link {
            display:flex; align-items:center; gap:12px;
            padding:10px 12px; border-radius:var(--r);
            text-decoration:none; color:var(--text-2);
            font-size:13.5px; font-weight:500;
            transition:all var(--t); position:relative; overflow:hidden;
        }
        .nav-link:hover { background:var(--bg-hover); color:var(--text-1); }
        .nav-link.active { background:rgba(99,102,241,0.15); color:var(--accent-light); }
        .nav-link.active::before {
            content:''; position:absolute; left:0; top:20%; height:60%;
            width:3px; background:var(--grad); border-radius:0 3px 3px 0;
        }
        .nav-link .nav-icon {
            width:32px; height:32px; display:flex; align-items:center; justify-content:center;
            border-radius:8px; font-size:13px; background:rgba(255,255,255,0.04);
            flex-shrink:0; transition:background var(--t);
        }
        .nav-link.active .nav-icon { background:rgba(99,102,241,0.2); color:var(--accent-light); }
        .nav-link:hover .nav-icon { background:rgba(99,102,241,0.1); }
        .sidebar-footer { padding:16px; border-top:1px solid var(--border); }
        .sidebar-version { font-size:11px; color:var(--text-3); text-align:center; }

        /* OVERLAY */
        #sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); backdrop-filter:blur(3px); z-index:1040; }
        #sidebar-overlay.show { display:block; }

        /* TOPBAR */
        #topbar {
            height:var(--topbar-h); display:flex; align-items:center; justify-content:space-between;
            padding:0 28px;
            background:rgba(4,12,24,0.7); backdrop-filter:blur(16px);
            border-bottom:1px solid var(--border);
            position:sticky; top:0; z-index:900;
        }
        .topbar-left { display:flex; align-items:center; gap:14px; }
        #hamburger {
            display:none; background:none; border:1px solid var(--border);
            color:var(--text-2); width:36px; height:36px; border-radius:8px;
            cursor:pointer; font-size:15px; transition:all var(--t);
            align-items:center; justify-content:center;
        }
        #hamburger:hover { border-color:var(--accent); color:var(--accent); }
        .topbar-title { font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:15px; color:var(--text-1); }
        .topbar-right { display:flex; align-items:center; gap:10px; }
        .topbar-btn {
            display:flex; align-items:center; justify-content:center;
            width:36px; height:36px; border-radius:8px;
            border:1px solid var(--border); background:transparent;
            color:var(--text-2); cursor:pointer; transition:all var(--t); font-size:14px; text-decoration:none;
        }
        .topbar-btn:hover { border-color:var(--accent); color:var(--accent); background:rgba(99,102,241,0.08); }
        .topbar-user {
            display:flex; align-items:center; gap:8px;
            padding:5px 10px 5px 5px;
            border:1px solid var(--border); border-radius:40px;
            cursor:pointer; transition:border-color var(--t);
        }
        .topbar-user:hover { border-color:var(--accent); }
        .topbar-avatar {
            width:28px; height:28px; background:var(--grad); border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:11px; font-weight:700; color:#fff;
        }
        .topbar-username { font-size:12px; font-weight:500; color:var(--text-2); }

        /* FLASH */
        .flash-alert {
            display:flex; align-items:center; gap:12px;
            padding:13px 18px; border-radius:var(--r); margin-bottom:24px;
            font-size:13.5px; font-weight:500; animation:fadeInDown .35s ease; border:1px solid;
        }
        .flash-alert.success { background:rgba(16,185,129,0.1); border-color:rgba(16,185,129,0.25); color:#34D399; }
        .flash-close { margin-left:auto; background:none; border:none; color:inherit; cursor:pointer; opacity:.6; font-size:16px; }
        .flash-close:hover { opacity:1; }

        /* PAGE HEADER */
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
        .page-title { font-family:'Space Grotesk',sans-serif; font-size:22px; font-weight:700; color:var(--text-1); display:flex; align-items:center; gap:10px; }
        .page-title .title-icon {
            width:38px; height:38px; background:var(--grad-soft);
            border:1px solid var(--border); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            font-size:15px; color:var(--accent-light);
        }

        /* CARDS */
        .card { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--r2); backdrop-filter:blur(12px); box-shadow:var(--shadow-card); transition:box-shadow var(--t),border-color var(--t),transform var(--t); }
        .card:hover { border-color:var(--border-hover); box-shadow:var(--shadow-glow); }
        .card-header { padding:16px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; gap:10px; }
        .card-title { font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:14px; color:var(--text-1); display:flex; align-items:center; gap:8px; }
        .card-title i { color:var(--accent-light); }
        .card-body { padding:20px; }

        /* STAT CARDS */
        .stat-card {
            padding:22px; border-radius:var(--r2); border:1px solid var(--border);
            background:var(--bg-card); backdrop-filter:blur(12px);
            position:relative; overflow:hidden; transition:all var(--t);
        }
        .stat-card::after { content:''; position:absolute; inset:0; background:var(--grad-soft); opacity:0; transition:opacity var(--t); }
        .stat-card:hover { border-color:var(--border-hover); transform:translateY(-3px); box-shadow:var(--shadow-glow); }
        .stat-card:hover::after { opacity:1; }
        .stat-card-inner { position:relative; z-index:1; }
        .stat-icon { width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:18px; margin-bottom:16px; }
        .stat-icon.indigo  { background:rgba(99,102,241,0.18); color:var(--accent-light); }
        .stat-icon.cyan    { background:rgba(6,182,212,0.18);  color:var(--cyan); }
        .stat-icon.purple  { background:rgba(168,85,247,0.18); color:var(--purple); }
        .stat-icon.success { background:rgba(16,185,129,0.18); color:var(--success); }
        .stat-label { font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--text-3); margin-bottom:4px; }
        .stat-value { font-family:'Space Grotesk',sans-serif; font-size:30px; font-weight:700; color:var(--text-1); line-height:1; animation:countUp .5s ease both; }

        /* TABLES */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead th { padding:11px 16px; font-size:11px; font-weight:600; letter-spacing:.07em; text-transform:uppercase; color:var(--text-3); background:rgba(4,12,28,0.6); border-bottom:1px solid var(--border); white-space:nowrap; }
        tbody tr { border-bottom:1px solid rgba(99,102,241,0.06); transition:background var(--t); }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:var(--bg-hover); }
        tbody td { padding:13px 16px; font-size:13.5px; color:var(--text-1); vertical-align:middle; }
        .td-muted { color:var(--text-2); font-size:12.5px; }

        /* BADGES */
        .badge { display:inline-flex; align-items:center; gap:4px; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; letter-spacing:.03em; }
        .badge-indigo  { background:rgba(99,102,241,0.18); color:var(--accent-light); }
        .badge-cyan    { background:rgba(6,182,212,0.18);  color:var(--cyan); }
        .badge-success { background:rgba(16,185,129,0.18); color:var(--success); }
        .badge-warning { background:rgba(245,158,11,0.18); color:var(--warning); }
        .badge-danger  { background:rgba(239,68,68,0.18);  color:var(--danger); }
        .badge-gray    { background:rgba(148,163,184,0.12); color:var(--text-2); }

        /* BUTTONS */
        .btn { display:inline-flex; align-items:center; gap:7px; padding:9px 18px; border-radius:var(--r); font-size:13px; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all var(--t); font-family:'Inter',sans-serif; white-space:nowrap; }
        .btn-primary { background:var(--grad); color:#fff; box-shadow:0 4px 20px rgba(99,102,241,0.35); }
        .btn-primary:hover { transform:translateY(-1px); box-shadow:0 6px 28px rgba(99,102,241,0.5); color:#fff; text-decoration:none; }
        .btn-outline { background:transparent; border:1px solid var(--border); color:var(--text-2); }
        .btn-outline:hover { border-color:var(--accent); color:var(--accent-light); background:rgba(99,102,241,0.08); text-decoration:none; }
        .btn-ghost { background:rgba(255,255,255,0.04); border:1px solid var(--border); color:var(--text-2); }
        .btn-ghost:hover { background:rgba(99,102,241,0.1); border-color:var(--accent); color:var(--accent-light); text-decoration:none; }
        .btn-sm { padding:6px 13px; font-size:12px; }
        .btn-info-sm { background:rgba(6,182,212,0.12); color:var(--info); border:1px solid rgba(6,182,212,0.2); }
        .btn-info-sm:hover { background:rgba(6,182,212,0.22); text-decoration:none; }
        .btn-success-sm { background:rgba(16,185,129,0.15); color:var(--success); border:1px solid rgba(16,185,129,0.25); }
        .btn-success-sm:hover { background:rgba(16,185,129,0.25); text-decoration:none; }

        /* FORMS */
        .form-group { margin-bottom:20px; }
        .form-label { display:block; font-size:12.5px; font-weight:600; color:var(--text-2); margin-bottom:7px; letter-spacing:.03em; }
        .form-control { width:100%; padding:10px 14px; background:var(--bg-input); border:1px solid var(--border); border-radius:var(--r); color:var(--text-1); font-size:13.5px; font-family:'Inter',sans-serif; transition:all var(--t); outline:none; appearance:none; }
        .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(99,102,241,0.15); }
        .form-control::placeholder { color:var(--text-3); }
        .form-control.is-invalid { border-color:var(--danger); }
        .num-wrap { position:relative; display:flex; }
        .num-wrap input[type="number"] { padding-right:30px; -moz-appearance:textfield; }
        .num-wrap input[type="number"]::-webkit-outer-spin-button,
        .num-wrap input[type="number"]::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
        .num-spin { position:absolute; right:1px; top:1px; bottom:1px; width:28px; display:flex; flex-direction:column; border-left:1px solid var(--border); border-radius:0 calc(var(--r) - 1px) calc(var(--r) - 1px) 0; overflow:hidden; }
        .num-spin button { flex:1; background:var(--bg-input); border:none; color:var(--text-2); cursor:pointer; font-size:8px; line-height:1; transition:background var(--t),color var(--t); padding:0; }
        .num-spin button:hover { background:var(--accent); color:#fff; }
        .num-spin button:first-child { border-bottom:1px solid var(--border); }
        .invalid-feedback { font-size:12px; color:var(--danger); margin-top:5px; }
        .input-group { display:flex; gap:8px; }
        .input-group .form-control { flex:1; }

        /* INFO ROW (detail page) */
        .info-row { display:flex; padding:12px 0; border-bottom:1px solid var(--border); align-items:flex-start; gap:16px; }
        .info-row:last-child { border-bottom:none; }
        .info-label { font-size:12px; font-weight:600; color:var(--text-3); text-transform:uppercase; letter-spacing:.05em; min-width:130px; flex-shrink:0; padding-top:2px; }
        .info-value { font-size:13.5px; color:var(--text-1); }

        /* PROGRESS */
        .progress-bar-wrap { background:rgba(255,255,255,0.06); border-radius:20px; height:6px; overflow:hidden; margin-top:6px; }
        .progress-bar { height:100%; border-radius:20px; background:var(--grad); transition:width .6s ease; }

        /* DIVIDER */
        .divider { border:none; border-top:1px solid var(--border); margin:22px 0; }

        /* EMPTY STATE */
        .empty-state { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:60px 20px; color:var(--text-3); }
        .empty-icon { width:64px; height:64px; background:rgba(99,102,241,0.08); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:24px; color:var(--accent-light); margin-bottom:16px; opacity:.6; }
        .empty-state p { font-size:14px; margin-bottom:16px; }

        /* FOOTER */
        #app-footer { padding:16px 28px; border-top:1px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:12px; color:var(--text-3); background:rgba(4,12,24,0.4); }

        /* ANIMATIONS */
        @keyframes fadeInDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeInUp   { from{opacity:0;transform:translateY(16px)}  to{opacity:1;transform:translateY(0)} }
        @keyframes countUp    { from{opacity:0;transform:scale(.85)} to{opacity:1;transform:scale(1)} }
        .anim-up   { animation:fadeInUp .4s ease both; }
        .anim-up-1 { animation:fadeInUp .4s .05s ease both; }
        .anim-up-2 { animation:fadeInUp .4s .10s ease both; }
        .anim-up-3 { animation:fadeInUp .4s .15s ease both; }
        .anim-up-4 { animation:fadeInUp .4s .20s ease both; }

        /* UTILITIES */
        .d-flex{display:flex} .align-center{align-items:center} .justify-between{justify-content:space-between}
        .flex-wrap{flex-wrap:wrap} .gap-2{gap:8px} .gap-3{gap:12px}
        .mt-2{margin-top:8px} .mb-2{margin-bottom:8px} .mb-3{margin-bottom:16px} .mb-4{margin-bottom:24px}
        .text-muted{color:var(--text-2);font-size:13px} .text-small{font-size:12px}
        .fw-600{font-weight:600} .fw-700{font-weight:700;font-family:'Space Grotesk',sans-serif}
        .text-accent{color:var(--accent-light)} .text-success{color:var(--success)}
        .text-warning{color:var(--warning)} .text-danger{color:var(--danger)} .text-cyan{color:var(--cyan)}
        .w-100{width:100%}
        .row{display:grid;gap:20px}
        .row-3{grid-template-columns:repeat(3,1fr)}
        .row-2{grid-template-columns:repeat(2,1fr)}
        .row-3-1{grid-template-columns:2fr 1fr}

        /* RESPONSIVE */
        @media(max-width:900px){.row-3{grid-template-columns:repeat(2,1fr)} .row-3-1{grid-template-columns:1fr}}
        @media(max-width:768px){
            #sidebar{transform:translateX(-100%)}
            #sidebar.open{transform:translateX(0);box-shadow:4px 0 40px rgba(0,0,0,0.6)}
            #main-wrapper{margin-left:0}
            #hamburger{display:flex}
            #page-content{padding:20px 16px 32px}
            #topbar{padding:0 16px}
            .page-title{font-size:18px}
            .row-3,.row-2{grid-template-columns:1fr}
            .page-header{flex-direction:column;align-items:flex-start}
            .stat-value{font-size:26px}
            #app-footer{padding:12px 16px}
        }
        @media(max-width:480px){
            .btn{padding:8px 14px;font-size:12.5px}
            .card-header{flex-direction:column;align-items:flex-start}
            .info-row{flex-direction:column;gap:4px}
            .info-label{min-width:auto}
        }
    </style>
    @yield('styles')
</head>
<body>
<div id="app-wrapper">
    @include('partials.navbar')
    <div id="sidebar-overlay" onclick="closeSidebar()"></div>
    <div id="main-wrapper">
        @include('partials.header')
        <main id="page-content">
            @if(session('success'))
                <div class="flash-alert success anim-up" id="flash-msg">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button class="flash-close" onclick="document.getElementById('flash-msg').remove()"><i class="fas fa-times"></i></button>
                </div>
            @endif
            @yield('content')
        </main>
        @include('partials.footer')
    </div>
</div>
<script>
    function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('sidebar-overlay').classList.add('show');document.body.style.overflow='hidden';}
    function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebar-overlay').classList.remove('show');document.body.style.overflow='';}
    document.addEventListener('keydown',e=>{if(e.key==='Escape')closeSidebar();});
</script>
@yield('scripts')
</body>
</html>
