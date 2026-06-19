<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 240px; background: #1e2a3a; color: #cdd6e0; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-brand { padding: 1.25rem 1.5rem; font-size: 1.15rem; font-weight: 700; color: #fff; border-bottom: 1px solid #2c3e50; letter-spacing: .5px; }
        .sidebar-brand span { color: #4e9af1; }
        .sidebar-nav { flex: 1; padding: 1rem 0; }
        .nav-group-label { font-size: .68rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: #6b7f94; padding: .5rem 1.5rem .25rem; }
        .sidebar-nav a { display: flex; align-items: center; gap: .65rem; padding: .6rem 1.5rem; color: #a8b8c8; text-decoration: none; font-size: .875rem; transition: background .15s, color .15s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: #2c3e50; color: #fff; }
        .sidebar-nav a svg { width: 16px; height: 16px; flex-shrink: 0; }
        .sidebar-footer { padding: 1rem 1.5rem; border-top: 1px solid #2c3e50; }
        .sidebar-footer form button { background: none; border: none; color: #a8b8c8; font-size: .875rem; cursor: pointer; display: flex; align-items: center; gap: .5rem; padding: 0; }
        .sidebar-footer form button:hover { color: #fff; }

        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #fff; padding: .875rem 1.75rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; }
        .topbar h1 { font-size: 1.1rem; font-weight: 600; color: #1a202c; }
        .topbar-user { font-size: .85rem; color: #64748b; }
        .content { flex: 1; padding: 1.75rem; }

        /* Cards */
        .card { background: #fff; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; }
        .card-header { padding: 1rem 1.25rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; }
        .card-header h2 { font-size: .95rem; font-weight: 600; color: #1a202c; }
        .card-body { padding: 1.25rem; }

        /* Table */
        table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        thead th { background: #f8fafc; padding: .65rem 1rem; text-align: left; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        tbody td { padding: .75rem 1rem; border-bottom: 1px solid #f1f5f9; color: #374151; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafbfc; }

        /* Badges */
        .badge { display: inline-block; padding: .2rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 600; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .9rem; border-radius: 6px; font-size: .825rem; font-weight: 500; cursor: pointer; text-decoration: none; border: 1px solid transparent; transition: opacity .15s; }
        .btn:hover { opacity: .85; }
        .btn-primary { background: #3b82f6; color: #fff; }
        .btn-secondary { background: #f1f5f9; color: #374151; border-color: #e2e8f0; }
        .btn-danger { background: #fee2e2; color: #991b1b; }
        .btn-sm { padding: .3rem .65rem; font-size: .78rem; }

        /* Forms */
        .form-group { margin-bottom: 1.1rem; }
        .form-group label { display: block; font-size: .825rem; font-weight: 500; color: #374151; margin-bottom: .35rem; }
        .form-control { width: 100%; padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: .875rem; color: #1a202c; background: #fff; transition: border-color .15s; outline: none; }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
        textarea.form-control { min-height: 120px; resize: vertical; }
        select.form-control { cursor: pointer; }
        .form-error { color: #dc2626; font-size: .78rem; margin-top: .3rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-actions { display: flex; gap: .75rem; margin-top: 1.5rem; }

        /* Alerts */
        .alert { padding: .75rem 1rem; border-radius: 6px; font-size: .875rem; margin-bottom: 1.25rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.75rem; }
        .stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem; }
        .stat-label { font-size: .78rem; color: #64748b; font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #1a202c; margin-top: .25rem; }
        .stat-card.blue .stat-value { color: #3b82f6; }
        .stat-card.green .stat-value { color: #10b981; }
        .stat-card.purple .stat-value { color: #8b5cf6; }

        /* Pagination */
        .pagination { display: flex; gap: .35rem; margin-top: 1rem; justify-content: flex-end; }
        .pagination a, .pagination span { padding: .35rem .7rem; border-radius: 5px; font-size: .8rem; border: 1px solid #e2e8f0; color: #374151; text-decoration: none; }
        .pagination .active { background: #3b82f6; color: #fff; border-color: #3b82f6; }
        .pagination a:hover { background: #f1f5f9; }

        /* Empty state */
        .empty-state { text-align: center; padding: 3rem 1rem; color: #94a3b8; }
        .empty-state p { font-size: .9rem; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand"><span>HR</span>Hunt Admin</div>
    <nav class="sidebar-nav">
        <div class="nav-group-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>

        <div class="nav-group-label">Manage</div>
{{--        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">--}}
{{--            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>--}}
{{--            Users--}}
{{--        </a>--}}
        <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Posts
        </a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            Categories
        </a>
    </nav>
    <div class="sidebar-footer">
{{--        <form method="POST" action="{{ route('admin.logout') }}">--}}
{{--            @csrf--}}
{{--            <button type="submit">--}}
{{--                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>--}}
{{--                Logout--}}
{{--            </button>--}}
{{--        </form>--}}
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <h1>@yield('page-title', 'Dashboard')</h1>
        <span class="topbar-user">{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

</body>
</html>
