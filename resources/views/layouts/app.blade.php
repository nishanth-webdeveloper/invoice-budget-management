<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Finora Admin') | Finora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f4f6fb;color:#20283b;font-family:Inter,system-ui,sans-serif}
        .sidebar{width:250px;min-height:100vh;background:#17233f;color:#cbd5e1;position:fixed;padding:25px 16px}
        .brand{font-size:23px;font-weight:800;color:white;margin:5px 12px 35px}
        .nav-link{color:#b8c4d8;border-radius:10px;padding:12px 14px;margin:4px 0}
        .nav-link:hover,.nav-link.active{background:#2d4168;color:white}
        .main{margin-left:250px;padding:30px}
        .topbar,.panel,.stat{background:white;border:1px solid #edf0f6;border-radius:16px;box-shadow:0 5px 20px #18294b08}
        .stat{padding:22px}.stat small{color:#7b879b}.stat h3{font-weight:800;margin:10px 0 0}
        .panel{padding:22px}.table thead th{color:#8490a5;font-size:12px;text-transform:uppercase;letter-spacing:.05em}
        .btn-primary{background:#5268e8;border-color:#5268e8}.content-title{font-weight:800}
        @media(max-width:800px){.sidebar{position:relative;width:100%;min-height:auto}.main{margin-left:0;padding:16px}}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><i class="bi bi-wallet2 me-2"></i>FINORA</div>
    <div class="text-uppercase small px-3 mb-2 opacity-50">Workspace</div>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid me-2"></i> Dashboard</a>
        <a class="nav-link {{ request()->is('purchase-invoices*') ? 'active' : '' }}" href="{{ route('purchase-invoices.index') }}"><i class="bi bi-bag me-2"></i> Purchase invoices</a>
        <a class="nav-link {{ request()->is('sales-invoices*') ? 'active' : '' }}" href="{{ route('sales-invoices.index') }}"><i class="bi bi-receipt me-2"></i> Sales invoices</a>
        <a class="nav-link" href="{{ route('budgets.index') }}"><i class="bi bi-pie-chart me-2"></i> Budgets</a>
        <a class="nav-link" href="{{ route('expenses.index') }}"><i class="bi bi-credit-card me-2"></i> Expenses</a>
        <a class="nav-link" href="{{ route('reports.index') }}"><i class="bi bi-graph-up me-2"></i> Reports</a>
        <a class="nav-link" href="{{ route('api.rates') }}"><i class="bi bi-currency-exchange me-2"></i> Exchange rates</a>
    </nav>
    <div class="small mt-5 px-3 opacity-50">INVOICE & BUDGET MANAGEMENT</div>
</aside>
<main class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><div class="text-secondary small">FINANCE / ADMIN</div><h4 class="content-title mb-0">@yield('heading','Dashboard')</h4></div>
        <div class="topbar px-3 py-2"><i class="bi bi-person-circle me-2"></i>Administrator</div>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-warning">{{ session('error') }}</div>@endif
    @yield('content')
</main>
</body></html>
