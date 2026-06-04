@extends('layouts.main', ['title' => 'Bestanden versturen'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bestanden <span class="small ms-1">Verzonden bestanden</span>
                    </span>
                    <a href="{{ route('file-sender.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                                <tr class="align-middle">
                                    <th class="bg-body-secondary text-center">
                                        <i class="fa-duotone fa-solid fa-file-archive"></i>
                                    </th>
                                    <th class="bg-body-secondary">Afzender</th>
                                    <th class="bg-body-secondary">Ontvanger E-mail</th>
                                    <th class="bg-body-secondary">Ontvanger Naam</th>
                                    <th class="bg-body-secondary">Downloads</th>
                                    <th class="bg-body-secondary">Status</th>
                                    <th class="bg-body-secondary">Activiteit</th>
                                    <th class="bg-body-secondary">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="show_expired">
                                            <label class="form-check-label" for="show_expired">
                                                Verlopen items
                                            </label>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>

                            @foreach($files as $file)
                                <tr class="align-middle filter-item {{ ($file->downloads === $file->max_downloads || $file->expires_at < now()) ? 'd-none expired' : '' }}">
                                    <td class="text-center">
                                        @if ($file->user->avatar)
                                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('storage/' . $file->user->avatar) }}" alt="{{ $file->user->email }}">
                                                @if ($file->user->is_enabled)
                                                    <span class="avatar-status bg-success"></span>
                                                @else
                                                    <span class="avatar-status bg-danger"></span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('assets/img/avatars/1.png') }}" alt="{{ $file->user->email }}">
                                                @if ($file->user->is_enabled)
                                                    <span class="avatar-status bg-success"></span>
                                                @else
                                                    <span class="avatar-status bg-danger"></span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            {{ $file->user->name }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $file->customer_email }}</div>
                                        <div class="small text-body-secondary text-nowrap">
                                            Verzonden op: {{ $file->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            {{ $file->customer_name }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($file->downloads > 0)
                                            <span class="badge bg-warning">
                                                {{ $file->downloads }}
                                            </span>
                                        @else
                                            <span class="badge bg-primary">
                                                {{ $file->downloads }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($file->downloads === $file->max_downloads || $file->expires_at < now())
                                            <span class="badge bg-danger">
                                                Verlopen
                                            </span>
                                        @else
                                            <span class="badge bg-info">
                                                Actief
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary">Laatste downloads</div>
                                        <div class="fw-semibold text-nowrap">
                                            {{ $file->updated_at->isoFormat('D MMMM, Y H:mm') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('file-sender.show', $file) }}" class="btn btn-sm btn-light">
                                                <i class="fa-duotone fa-solid fa-pen"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>
    </div>

@endsection
