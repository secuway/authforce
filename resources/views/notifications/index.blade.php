@extends('layouts.main', ['title' => 'Meldingen'])

@section('head')
    <script src="{{ asset('react/app.js') }}" defer></script>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Meldingen <span class="small ms-1">Overzicht</span>
                    </span>
                    <div>


                    </div>

                </div>

                <div class="card-body">

                    <div id="notifications-component"></div>

                </div>

            </div>

        </div>
    </div>

@endsection
