@extends('layouts.main', ['title' => 'Wachtwoordsets'])


@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                        <span>
                            Wachtwoordsets <span class="small ms-1">Overzicht van de wachtwoord sets</span>
                        </span>
                    <a href="{{ route('admin.password-sets.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                            <tr class="align-middle">
                                <th class="bg-body-secondary text-center">
                                    <i class="fa-duotone fa-solid fa-folder-gear"></i>
                                </th>
                                <th class="bg-body-secondary">Naam</th>
                                <th class="bg-body-secondary">Omschrijving</th>
                                <th class="bg-body-secondary">Status</th>
                                <th class="bg-body-secondary"></th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($sets as $set)
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <div class="avatar avatar-md bg-primary-subtle">
                                            <img class="avatar-img" src="{{ asset('assets/img/cryptex.png') }}" alt="Cryptex">
                                            @if ($set->is_active)
                                                <span class="avatar-status bg-success"></span>
                                            @else
                                                <span class="avatar-status bg-danger"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $set->name }}</div>
                                        <div class="small text-body-secondary text-nowrap">
                                            Aangemaakt op: {{ $set->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $set->description }}</div>
                                    </td>
                                    <td>
                                        @if ($set->is_active)
                                            <span class="badge bg-success">Actief</span>
                                        @else
                                            <span class="badge bg-danger">Inactief</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('admin.password-sets.show', $set) }}" class="btn btn-sm btn-light">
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
