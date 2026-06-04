@extends('layouts.main', ['title' => 'Bitdefender Endpoints'])

@section('head')
    <script src="{{ asset('react/app.js') }}" defer></script>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bitdefender <span class="small ms-1">Endpoints</span>
                    </span>
                    <div>


                    </div>

                </div>

                <div class="card-body">

                    <div id="endpoints-component"></div>

                </div>

            </div>

        </div>
    </div>

@endsection
