@extends('layouts.main', ['title' => 'Gebruikers'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Gebruikers <span class="small ms-1">Alle gebruikers op een rijtje</span>
                    </span>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                            <tr class="align-middle">
                                <th class="bg-body-secondary text-center">
                                    <i class="fa-duotone fa-solid fa-users-class"></i>
                                </th>
                                <th class="bg-body-secondary">Gebruiker</th>
                                <th class="bg-body-secondary">E-mail</th>
                                <th class="bg-body-secondary">Rol</th>
                                <th class="bg-body-secondary">Type</th>
                                <th class="bg-body-secondary">Status</th>
                                <th class="bg-body-secondary">Activiteit</th>
                                <th class="bg-body-secondary"></th>
                            </tr>
                            </thead>
                            <tbody>

                                @foreach($users as $user)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            @if ($user->avatar)
                                                <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->email }}">
                                                    @if ($user->is_enabled)
                                                        <span class="avatar-status bg-success"></span>
                                                    @else
                                                        <span class="avatar-status bg-danger"></span>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('assets/img/avatars/1.png') }}" alt="{{ $user->email }}">
                                                    @if ($user->is_enabled)
                                                        <span class="avatar-status bg-success"></span>
                                                    @else
                                                        <span class="avatar-status bg-danger"></span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="text-nowrap">
                                                {{ $user->name }} <small class="text-body-secondary">({{ ($user->is_local_user) ? 'Lokaal' : 'Microsoft' }})</small>
                                            </div>
                                            <div class="small text-body-secondary text-nowrap">
                                                Geregistreerd op: {{ $user->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">{{ $user->email }}</div>
                                        </td>
                                        <td>
                                            @if ($user->isAdmin())
                                                <span class="badge bg-warning">Administrator</span>
                                            @elseif($user->isFinancial())
                                                <span class="badge bg-danger-subtle">Financieel</span>
                                            @else
                                                <span class="badge bg-primary">Gebruiker</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($user->is_local_user)
                                                <span class="badge bg-info">Lokaal</span>
                                            @else
                                                <span class="badge bg-secondary">Extern</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($user->is_enabled)
                                                <span class="badge bg-success">Ingeschakeld</span>
                                            @else
                                                <span class="badge bg-danger">Uitgeschakeld</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary">Laatste login</div>
                                            <div class="fw-semibold text-nowrap">
                                                {{ $user->last_login_at->isoFormat('D MMMM, Y H:mm') }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light">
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
