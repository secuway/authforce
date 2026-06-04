@extends('layouts.main', ['title' => 'Algemene instellingen'])

@section('content')

    <div class="row">

        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Algemene instellingen <span class="small ms-1">Aanpassen</span>
                    </span>
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.settings.common.update') }}" novalidate>
                    @csrf

                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Algemeen</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-12">

                                @foreach ($settings as $setting)

                                    @if ($setting->type === 'boolean')
                                        <div class="mb-3">
                                            <label for="{{ $setting->key }}" class="form-label">{{ $setting->label }}</label>
                                            <select class="form-select" id="{{ $setting->key }}" name="{{ $setting->key }}">
                                                <option value="1" @selected($setting->value == '1')>True (Aan)</option>
                                                <option value="0" @selected($setting->value == '0')>False (Uit)</option>
                                            </select>
                                        </div>
                                        @continue
                                    @endif

                                    <div class="mb-3">
                                        <label for="{{ $setting->key }}" class="form-label">{{ $setting->label }}</label>
                                        <input type="{{ $setting->type }}" class="form-control" value="{{ $setting->value }}" id="{{ $setting->key }}" name="{{ $setting->key }}" placeholder="{{ $setting->label }}" >
                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-warning text-white ms-2">Annuleren</a>
                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
