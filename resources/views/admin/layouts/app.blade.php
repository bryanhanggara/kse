<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - KSE UNSRI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e293b;
            --sidebar-text: #e2e8f0;
            --sidebar-hover: #334155;
            --header-height: 56px;
        }
        body { min-height: 100vh; background: #f1f5f9; }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        .admin-sidebar-brand {
            padding: 1.25rem;
            font-weight: 700;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .admin-sidebar-nav { padding: 1rem 0; }
        .admin-sidebar-nav .nav-link {
            color: var(--sidebar-text);
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .admin-sidebar-nav .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .admin-sidebar-nav .nav-link.active { background: #3b82f6; color: #fff; }
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .admin-header {
            height: var(--header-height);
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
        }
        .admin-content { flex: 1; padding: 1.5rem; }
        .admin-card {
            background: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 1.5rem;
        }
        .admin-footer {
            border-top: 1px solid #e2e8f0;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-brand">KSE Admin</div>
            <nav class="admin-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-link @if(Route::currentRouteName() == 'admin.dashboard') active @endif">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('admin.program.index') }}" class="nav-link @if(str_starts_with(Route::currentRouteName() ?? '', 'admin.program')) active @endif">
                    <span>📋</span> Program
                </a>
                <a href="{{ route('admin.blog.index') }}" class="nav-link @if(str_starts_with(Route::currentRouteName() ?? '', 'admin.blog')) active @endif">
                    <span>📝</span> Blog
                </a>
                <a href="{{ route('admin.dokumen.index') }}" class="nav-link @if(str_starts_with(Route::currentRouteName() ?? '', 'admin.dokumen')) active @endif">
                    <span>📁</span> Dokumen
                </a>
                <a href="{{ route('admin.criticare.index') }}" class="nav-link @if(str_starts_with(Route::currentRouteName() ?? '', 'admin.criticare')) active @endif">
                    <span>💬</span> Criticare
                </a>
            </nav>
        </aside>
        <main class="admin-main">
            <header class="admin-header">
                <h5 class="mb-0">@yield('header', 'Admin')</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small">{{ auth()->user()->name ?? '' }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                </div>
            </header>
            <div class="admin-content">
                @yield('content')
            </div>
            <footer class="admin-footer text-center py-2 text-muted small">
                V.1.0.0
            </footer>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
