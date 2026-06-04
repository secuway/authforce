@extends('layouts.main', ['title' => 'Abonnementen'])

@section('head')
    <script src="{{ asset('react/app.js') }}" defer></script>
@endsection

@section('content')

    <div class="row">

        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Abonnementen <span class="small ms-1">importeren</span>
                    </span>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div id="subscriptions-settings-component"></div>

                </div>

            </div>

        </div>
    </div>

@endsection
