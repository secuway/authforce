<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <meta name="description" content="Jellema Automatisering | AuthForce">
        <meta name="author" content="Jellema Automatisering">
        <meta name="keyword" content="Jellema Automatisering, AuthForce">

        <title>Jellema Automatisering | AuthForce</title>

        @include('layouts.partials._head._favicons')

        @include('layouts.partials._head._styles')
    </head>

    <body>

        <div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center">
            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-lg-8">

                        @if ($errors->any())
                            <div class="d-block d-md-flex row">

                                <div class="alert alert-danger alert-dismissible fade show col-md-12 p-4 mt-4" role="alert">
                                    <h4 class="alert-heading">Oeps!</h4>
                                    <p>Er ging iets mis bij de jou laatste actie.</p>
                                    <hr>
                                    @foreach($errors->all() as $error)
                                        <p class="mb-0">{{ $error }}</p>
                                    @endforeach
                                </div>

                            </div>
                        @endif

                        @if(session('success'))
                            <div class="d-block d-md-flex row">

                                <div class="alert alert-success alert-dismissible fade show col-md-12 p-4 mt-4" role="alert">
                                    <h4 class="alert-heading">Gelukt!</h4>
                                    <p>{{ session('success') }}</p>
                                </div>

                            </div>
                        @endif

                        <div class="card-group d-block d-md-flex row">
                            <div class="card col-md-7 p-4 mb-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <h2 class="text-center mb-4">SecuWay</h2>
                                            <a href="{{ route('auth.redirect') }}" class="btn btn-primary p-4 w-100 mb-4" type="button">
                                                <i class="fa-brands fa-windows fa-2xl pe-2"></i> Inloggen met Microsoft
                                            </a>

                                            <div class="text-center mb-4">
                                                <a class="p-4 w-100 text-center text-muted text-decoration-none" data-coreui-toggle="collapse" href="#legacyLogin" role="button" aria-expanded="false" aria-controls="legacyLogin">
                                                    Legacy Inloggen
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card col-md-5 text-white bg-body-secondary py-5">
                                <div class="card-body text-center">
                                    <div>
                                        <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo" width="100%" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="collapse" id="legacyLogin">

                            <div class="card-group d-block d-md-flex row">
                                <div class="card col-md-12 p-4 mt-4">

                                    <form method="POST" action="{{ route('auth.login') }}">
                                        @csrf
                                        <div class="card-body">
                                            <h1>Legacy Inloggen</h1>
                                            <p class="text-body-secondary">Inloggen met lokale gebruiker</p>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">
                                                    <i class="fa-duotone fa-solid fa-user"></i>
                                                </span>
                                                <input class="form-control" name="email" type="text" placeholder="user@example.nl">
                                            </div>
                                            <div class="input-group mb-4">
                                                <span class="input-group-text">
                                                    <i class="fa-duotone fa-solid fa-lock"></i>
                                                </span>
                                                <input class="form-control" name="password" type="password" placeholder="Password">
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <button class="btn btn-primary px-4" type="submit">
                                                        <i class="fa-duotone fa-solid fa-sign-in-alt me-2"></i> Inloggen
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

        @include('layouts.partials._scripts')

    </body>
</html>
