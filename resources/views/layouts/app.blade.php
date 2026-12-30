<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | No-Dues Clearance</title>
    <style>
        :root{--navy:#101d3a;--blue:#3157d5;--bg:#f4f7fc;--ink:#17233d;--muted:#718096;--line:#e6ebf3}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink)}
        .top{background:linear-gradient(115deg,#101d3a,#1d3670);color:#fff;padding:17px max(5%,calc((100% - 1160px)/2));display:flex;align-items:center;justify-content:space-between;gap:20px;box-shadow:0 5px 20px #101d3a20}
        .brand{font-size:19px;font-weight:800;letter-spacing:-.3px}.brand small{display:block;font-size:11px;font-weight:500;color:#c7d4f2;margin-top:3px;letter-spacing:.3px}.top-tag{font-size:12px;color:#d8e3ff;background:#ffffff18;border:1px solid #ffffff25;padding:7px 12px;border-radius:30px}
        .wrap{max-width:1160px;margin:34px auto;padding:0 22px}.heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:22px}h1{font-size:28px;letter-spacing:-.8px;margin:0 0 6px}.sub{color:var(--muted);font-size:13px}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:8px;background:var(--blue);color:#fff;padding:10px 15px;text-decoration:none;font-size:13px;font-weight:650;cursor:pointer;transition:.15s}.btn:hover{filter:brightness(.94);transform:translateY(-1px)}.btn.gray{background:#edf1f7;color:#35445f}.btn.red{background:#dc4545}.btn.green{background:#0b9870}
        .panel{background:#fff;border:1px solid var(--line);border-radius:15px;padding:22px;box-shadow:0 8px 28px #20345b08}.alert{padding:13px 16px;border-radius:9px;margin-bottom:18px;background:#e5f8ee;color:#087344;border:1px solid #c8efda;font-size:13px}
        .stats{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:19px}.stat{background:white;border:1px solid var(--line);border-radius:13px;padding:17px 18px;box-shadow:0 5px 20px #20345b06}.stat-label{font-size:12px;color:var(--muted);font-weight:650}.stat-value{font-size:27px;font-weight:800;margin-top:5px;letter-spacing:-.8px}.stat-note{font-size:11px;color:var(--muted);margin-top:3px}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px}.filters input{flex:1;min-width:220px}.filters select{width:170px}input,select,textarea{width:100%;padding:11px 12px;border:1px solid #d6deea;border-radius:8px;background:white;font:inherit;color:var(--ink);outline:none}input:focus,select:focus,textarea:focus{border-color:#7892ec;box-shadow:0 0 0 3px #3157d51a}
        label{display:block;font-size:12px;font-weight:750;margin-bottom:7px;color:#34415b}.field{margin-bottom:17px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:14px 11px;border-bottom:1px solid #edf0f5;font-size:12px;vertical-align:middle}th{background:#f8faff;color:#68758d;font-size:10px;text-transform:uppercase;letter-spacing:.55px;font-weight:800}tbody tr:hover{background:#fbfcff}.pill{display:inline-block;border-radius:30px;padding:5px 10px;font-size:10px;font-weight:800}.Pending{background:#fff4d6;color:#946000}.Cleared{background:#dcf8e9;color:#087348}.Rejected{background:#ffe5e5;color:#ae3030}
        .actions{display:flex;gap:5px;align-items:center;flex-wrap:wrap}.actions form{display:inline}.actions .btn{padding:7px 9px;font-size:11px}.error{color:#d73535;font-size:11px;margin-top:5px}.detail{display:grid;grid-template-columns:1fr 1fr;gap:13px}.detail div{padding:14px;background:#f8faff;border:1px solid #edf1f7;border-radius:9px;font-size:13px}.detail b{display:block;color:#78849a;font-size:10px;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}.pagination{margin-top:18px}.pagination nav{display:flex;justify-content:center}.pagination a,.pagination span{padding:7px 10px;border:1px solid #e2e8f0;background:white;text-decoration:none;color:#334155;font-size:12px}.pagination .active span{background:var(--blue);color:white}
        .section-title{font-size:14px;font-weight:800;margin:0 0 14px}.footer{text-align:center;color:#9aa5b7;font-size:11px;padding:25px 0 8px}
        @media(max-width:760px){.stats{grid-template-columns:repeat(2,1fr)}.grid,.detail{grid-template-columns:1fr}.wrap{margin:22px auto}.panel{padding:15px}.top{padding:15px 20px}}@media(max-width:420px){.stats{gap:8px}.stat{padding:13px}.stat-value{font-size:22px}.heading h1{font-size:23px}}
    </style>
</head>
<body>
<header class="top"><div class="brand">🎓 No-Dues Clearance<small>STUDENT CLEARANCE MANAGEMENT SYSTEM</small></div><div class="top-tag">● Admin Portal</div></header>
<main class="wrap">
    @if(session('success'))<div class="alert">✓ &nbsp;{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert" style="background:#fff0f0;color:#a52a2a;border-color:#ffd5d5">Please check the highlighted fields and try again.</div>@endif
    @yield('content')
    <div class="footer">No-Dues Clearance Management System · Laravel CRUD Project</div>
</main>
</body></html>
