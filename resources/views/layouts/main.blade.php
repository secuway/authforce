<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <meta name="description" content="Jellema Automatisering | AuthForce">
        <meta name="author" content="Jellema Automatisering">
        <meta name="keyword" content="Jellema Automatisering, AuthForce">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="api-token" content="{{ auth()->user()->apiToken() }}">

        <title>Jellema Automatisering | {{ $title ?? 'SecuWay' }}</title>

        @include('layouts.partials._head._favicons')

        @include('layouts.partials._head._styles')

        @yield('head')

    </head>

    <body>
        @include('layouts.partials._sidebar')

        <div class="wrapper d-flex flex-column min-vh-100">
            @include('layouts.partials._header')

            <div class="body flex-grow-1">
                <div class="container-lg px-4">

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h4 class="alert-heading">Oeps!</h4>
                            <p>Er ging iets mis bij de jou laatste actie.</p>
                            <hr>
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fa-duotone fa-solid fa-exclamation-triangle flex-shrink-0 me-2" role="img" aria-label="Error:"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="fa-duotone fa-solid fa-thumbs-up flex-shrink-0 me-2" role="img" aria-label="Success:"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @yield('content')

                </div>
            </div>

            @include('layouts.partials._footer')
        </div>

        @include('layouts.partials._scripts')
    </body>
</html>
