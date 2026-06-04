@php
    $totalEndpoints = \App\Models\BitdefenderEndpoint::query()
        ->whereNotNull('synced_at')
        ->count();
@endphp

<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand">
            <img class="sidebar-brand-full ms-4" src="{{ asset('assets/logo/logo.png') }}"  height="50" alt="Jellema Logo">
            <img class="sidebar-brand-narrow" src="{{ asset('assets/logo/logo.png') }}"  width="32" height="32" alt="Jellema Logo">
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-dismiss="offcanvas" data-coreui-theme="dark" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
    </div>
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">

        <li class="nav-title">Tools</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-duotone fa-solid fa-passport nav-icon"></i> Dashboard
            </a>
        </li>

        @if (auth()->user()->isFinancial() || auth()->user()->isAdmin())

            <li class="nav-item">
                <a class="nav-link {{ request()->is('usage*') ? 'active' : '' }}" href="{{ route('usage') }}">
                    <i class="fa-duotone fa-solid fa-chart-line nav-icon"></i> Verbruik
                </a>
            </li>

        @endif

        <li class="nav-item">
            <a class="nav-link {{ request()->is('notifications*') ? 'active' : '' }}" href="{{ route('notifications') }}">
                <i class="fa-duotone fa-solid fa-bugs nav-icon"></i> Meldingen
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('endpoints*') ? 'active' : '' }}" href="{{ route('endpoints') }}">
                <i class="fa-duotone fa-solid fa-plug nav-icon"></i>

                <span class="flex-grow-1">
            Endpoints
        </span>

                <span class="badge bg-primary ms-auto">
            {{ number_format($totalEndpoints, 0, ',', '.') }}
        </span>
            </a>
        </li>

        @if (auth()->user()->isAdmin())

            <li class="nav-title">Administratie</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                    <i class="fa-duotone fa-solid fa-users-class nav-icon"></i> Gebruikers
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/companies*') ? 'active' : '' }}" href="{{ route('admin.companies') }}">
                    <i class="fa-duotone fa-solid fa-building nav-icon"></i> Bedrijven
                </a>
            </li>

            <li class="nav-group">
                <a class="nav-link nav-group-toggle" href="#">
                    <i class="fa-duotone fa-solid fa-folder-cog nav-icon"></i> Wachtwoorden
                </a>
                <ul class="nav-group-items compact">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.password-sets') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span> Wachtwoordsets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.complexity') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span> Complexiteit
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-group">
                <a class="nav-link nav-group-toggle" href="#">
                    <i class="fa-duotone fa-solid fa-cogs nav-icon"></i> Instellingen
                </a>
                <ul class="nav-group-items compact">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.settings.common') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span> Algemeen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.settings.subscriptions') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span> Abonnementen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.bitdefender') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span> Bitdefender GravityZone
                        </a>
                    </li>

                </ul>
            </li>

        @endif

    </ul>

    <div class="sidebar-footer border-top d-none d-md-flex">

    </div>

</div>
