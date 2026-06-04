<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        @include('layouts.partials._head._favicons')

        <title>
            Jellema Automatisering | {{ $title ?? 'SecuWay' }}
        </title>
        <!--     Fonts and icons     -->
        <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('vendors/fontawesome/css/all.css') }}">
        <!-- CSS Files -->
        <link id="pagestyle" href="{{ asset('file-sender/css/soft-design-system-pro.css') }}" rel="stylesheet" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link href="{{ asset('file-sender/css/app.css') }}" rel="stylesheet" />
        <script src="{{ asset('react/app.js') }}" defer></script>

    </head>

    <body class="presentation-page">
        <div id="file-sender-app" data-check-url="{{ route('file-sender.check-access') }}" data-download-url="{{ route('file-sender.download-file') }}"></div>
    </body>

</html>
