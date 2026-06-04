<header class="header header-sticky p-0 mb-4">
    <div class="container-fluid border-bottom px-4">
        <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
            <i class="fa-duotone fa-solid fa-bars"></i>
        </button>
        <ul class="header-nav d-none d-lg-flex">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    Dashboard
                </a>
            </li>
        </ul>
        <ul class="header-nav ms-auto">

            <li class="nav-item">
                <form class="d-flex ms-auto" role="search">
                    <input class="form-control me-2" type="search" placeholder="Zoeken">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fa-duotone fa-solid fa-search nav-icon"></i>
                    </button>
                </form>
            </li>

        </ul>
        <ul class="header-nav">

            <li class="nav-item py-1">
                <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
            </li>
            <li class="nav-item dropdown">

                <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="{{ route('dashboard') }}" role="button" aria-haspopup="true" aria-expanded="false">
                    @if (auth()->user()->avatar)
                        <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->email }}"></div>
                    @else
                        <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('assets/img/avatars/1.png') }}" alt="{{ auth()->user()->email }}"></div>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-end pt-0">

                    <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top pb-2">
                        {{ auth()->user()->name }} <br> <small>{{ auth()->user()->email }}</small>
                    </div>

                    <div class="dropdown-divider mt-0"></div>

                    <a class="dropdown-item" href="{{ route('auth.logout') }}">
                        <i class="fa-duotone fa-solid fa-arrow-left-from-bracket me-2"></i> Uitloggen
                    </a>

                </div>
            </li>
        </ul>

    </div>
    <div class="container-fluid px-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0">
                <li class="breadcrumb-item active">
                    <span>{{ $title ?? '' }}</span>
                </li>
            </ol>
        </nav>
    </div>
</header>
