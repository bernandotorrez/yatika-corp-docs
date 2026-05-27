<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="yatika-light" id="html-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DMS') — Yatika Corp</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Prevent theme flash --}}
    <script>
        (function(){
            var t = localStorage.getItem('dms-theme') || 'yatika-light';
            document.getElementById('html-root').setAttribute('data-theme', t);
        })();
    </script>
    @stack('styles')
</head>
<body class="antialiased">

<div class="drawer lg:drawer-open min-h-screen">
    <input id="main-drawer" type="checkbox" class="drawer-toggle" />

    {{-- ═══════════════════ MAIN CONTENT ═══════════════════ --}}
    <div class="drawer-content flex flex-col min-h-screen bg-base-200">

        {{-- ── Navbar ── --}}
        <header class="navbar-glass sticky top-0 z-30 px-4 h-14 flex items-center gap-3">

            {{-- Mobile hamburger --}}
            <label for="main-drawer" class="btn btn-ghost btn-sm btn-square lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </label>

            {{-- Mobile brand --}}
            <a href="{{ route('dashboard') }}" class="lg:hidden font-bold text-base-content text-sm">Yatika DMS</a>

            {{-- Breadcrumbs --}}
            <div class="flex-1 hidden lg:flex items-center">
                <div class="breadcrumbs text-xs text-base-content/50">
                    <ul>
                        <li><a href="{{ route('dashboard') }}" class="hover:text-primary transition-colors">Home</a></li>
                        @yield('breadcrumbs')
                    </ul>
                </div>
            </div>

            {{-- Right controls --}}
            <div class="flex items-center gap-1 ml-auto">

                {{-- Theme toggle --}}
                <button id="btn-theme-toggle"
                    class="btn btn-ghost btn-sm btn-circle tooltip tooltip-bottom"
                    data-tip="Toggle theme"
                    aria-label="Toggle theme">
                    <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                    </svg>
                    <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                </button>

                {{-- Notifications bell (placeholder) --}}
                <button class="btn btn-ghost btn-sm btn-circle tooltip tooltip-bottom" data-tip="Notifications">
                    <div class="indicator">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                </button>

                {{-- Divider --}}
                <div class="w-px h-5 bg-base-300 mx-1"></div>

                {{-- User menu --}}
                @auth
                <details class="dropdown dropdown-end">
                    <summary class="btn btn-ghost btn-sm h-9 px-2 gap-2 rounded-xl cursor-pointer list-none">
                        <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                        </div>
                        <div class="hidden sm:flex flex-col items-start leading-none">
                            <span class="text-xs font-semibold text-base-content">{{ Str::limit(auth()->user()->name, 18) }}</span>
                            <span class="text-[10px] text-base-content/50">{{ Str::limit(auth()->user()->email, 22) }}</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-base-content/40 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <ul class="dropdown-content mt-1 bg-base-100 border border-base-200 rounded-xl shadow-xl z-50 w-52 p-1.5 text-sm">
                        <li class="px-3 py-2.5 pointer-events-none border-b border-base-200 mb-1">
                            <p class="font-semibold text-base-content text-xs">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-base-content/50 mt-0.5">{{ auth()->user()->email }}</p>
                        </li>
                        <li>
                            <button id="btn-logout" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-error hover:bg-error/10 transition-colors text-xs font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Sign out
                            </button>
                        </li>
                    </ul>
                </details>
                @endauth
            </div>
        </header>

        {{-- ── Page content ── --}}
        <main class="flex-1 p-4 md:p-6 lg:p-8">
            @yield('content')
        </main>

        {{-- ── Footer ── --}}
        <footer class="px-6 py-3 border-t border-base-300 flex items-center justify-between text-[11px] text-base-content/40">
            <span>© {{ date('Y') }} PT Yatika Corporindo Tama</span>
            <span class="flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-success inline-block"></span>
                All systems operational
            </span>
        </footer>
    </div>

    {{-- ═══════════════════ SIDEBAR ═══════════════════ --}}
    <div class="drawer-side z-40">
        <label for="main-drawer" aria-label="Close sidebar" class="drawer-overlay"></label>

        <aside class="sidebar-gradient flex flex-col w-64 min-h-full border-r border-base-300">

            {{-- Brand --}}
            <div class="h-14 flex items-center px-5 border-b border-base-300 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="leading-none">
                        <p class="font-bold text-sm text-base-content">Yatika DMS</p>
                        <p class="text-[10px] text-base-content/40 mt-0.5">Document Management</p>
                    </div>
                </a>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

                @php
                    $navItem = function(string $route, string $label, string $icon, string $routePattern) {
                        $active = request()->routeIs($routePattern);
                        return compact('route', 'label', 'icon', 'active');
                    };
                @endphp

                {{-- Section: Main --}}
                <p class="text-[10px] font-semibold uppercase tracking-widest text-base-content/30 px-3 pb-1.5 pt-1">Main</p>

                @php
                    $mainItems = [
                        ['route' => route('dashboard'), 'label' => 'Dashboard', 'active' => request()->routeIs('dashboard*'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
                        ['route' => route('documents.index'), 'label' => 'Documents', 'active' => request()->routeIs('documents.*'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
                        ['route' => route('search.index'), 'label' => 'Search', 'active' => request()->routeIs('search.*'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>'],
                    ];
                @endphp

                @foreach($mainItems as $item)
                <a href="{{ $item['route'] }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
                          {{ $item['active']
                              ? 'bg-primary/10 text-primary font-semibold'
                              : 'text-base-content/60 hover:text-base-content hover:bg-base-300/60' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-primary' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        {!! $item['icon'] !!}
                    </svg>
                    {{ $item['label'] }}
                    @if($item['active'])
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary"></span>
                    @endif
                </a>
                @endforeach

                {{-- Approvals --}}
                @canAction('approve', null)
                @php $approvalActive = request()->routeIs('approvals.*'); @endphp
                <a href="{{ route('approvals.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
                          {{ $approvalActive ? 'bg-primary/10 text-primary font-semibold' : 'text-base-content/60 hover:text-base-content hover:bg-base-300/60' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Approvals
                    @if($approvalActive)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary"></span>@endif
                </a>
                @endCanAction

                {{-- Admin section --}}
                @php
                    $isAdmin = auth()->check() && auth()->user()->roles()->where('is_system', true)->exists();
                    $canManageRoles      = $isAdmin || !empty($userPermissions['manage_roles'] ?? []);
                    $canManageCompanies  = $isAdmin || !empty($userPermissions['manage_companies'] ?? []);
                    $canManageMasterData = $isAdmin || !empty($userPermissions['manage_master_data'] ?? []);
                    $canViewAuditLogs    = $isAdmin || !empty($userPermissions['view_audit_logs'] ?? []);
                    $showAdmin = $canManageRoles || $canManageCompanies || $canManageMasterData || $canViewAuditLogs;
                @endphp

                @if($showAdmin)
                <div class="pt-4 pb-1">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-base-content/30 px-3 pb-1.5">Administration</p>
                </div>

                @if($canManageRoles)
                @php $ra = request()->routeIs('roles.*'); @endphp
                <a href="{{ route('roles.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ $ra ? 'bg-primary/10 text-primary font-semibold' : 'text-base-content/60 hover:text-base-content hover:bg-base-300/60' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Roles
                    @if($ra)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary"></span>@endif
                </a>
                @endif

                @if($canManageCompanies)
                @php $ca = request()->routeIs('companies.*'); @endphp
                <a href="{{ route('companies.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ $ca ? 'bg-primary/10 text-primary font-semibold' : 'text-base-content/60 hover:text-base-content hover:bg-base-300/60' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Companies
                    @if($ca)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary"></span>@endif
                </a>
                @endif

                @if($canManageMasterData)
                @php $ma = request()->routeIs('master-data.*'); @endphp
                <a href="{{ route('master-data.discipline-codes.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ $ma ? 'bg-primary/10 text-primary font-semibold' : 'text-base-content/60 hover:text-base-content hover:bg-base-300/60' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582 4 8 4s8 1.79 8 4"/>
                    </svg>
                    Master Data
                    @if($ma)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary"></span>@endif
                </a>
                @endif

                @if($canViewAuditLogs)
                @php $ala = request()->routeIs('audit-logs.*'); @endphp
                <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ $ala ? 'bg-primary/10 text-primary font-semibold' : 'text-base-content/60 hover:text-base-content hover:bg-base-300/60' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Audit Logs
                    @if($ala)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary"></span>@endif
                </a>
                @endif
                @endif

            </nav>

            {{-- Sidebar footer --}}
            <div class="px-4 py-3 border-t border-base-300 flex items-center justify-between">
                <span class="text-[10px] text-base-content/30 font-medium">v1.0.0</span>
                <span class="flex items-center gap-1 text-[10px] text-success font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                    Live
                </span>
            </div>
        </aside>
    </div>
</div>

<form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="hidden">@csrf</form>

<script>
$(function () {
    var LIGHT = 'yatika-light', DARK = 'yatika-dark', KEY = 'dms-theme';

    function getTheme() { return document.getElementById('html-root').getAttribute('data-theme') || LIGHT; }

    function applyTheme(t) {
        document.getElementById('html-root').setAttribute('data-theme', t);
        localStorage.setItem(KEY, t);
        if (t === DARK) { $('#icon-sun').removeClass('hidden'); $('#icon-moon').addClass('hidden'); }
        else            { $('#icon-sun').addClass('hidden');    $('#icon-moon').removeClass('hidden'); }
    }

    applyTheme(getTheme());

    $('#btn-theme-toggle').on('click', function () {
        applyTheme(getTheme() === DARK ? LIGHT : DARK);
    });

    $('#btn-logout').on('click', function () {
        Swal.fire({
            title: 'Sign out?',
            text: 'You will be redirected to the login page.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sign out',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'var(--color-error)',
            customClass: { popup: 'rounded-2xl' }
        }).then(function (r) {
            if (r.isConfirmed) {
                $.post('{{ route('auth.logout') }}', { _token: '{{ csrf_token() }}' })
                    .always(function () { window.location.href = '{{ route('login') }}'; });
            }
        });
    });
});
</script>

@stack('scripts')
</body>
</html>
