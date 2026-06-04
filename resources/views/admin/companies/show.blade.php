@extends('layouts.main', ['title' => 'Bedrijf - ' . $company->name])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bedrijf <span class="small ms-1">{{ $company->name }}</span>
                    </span>

                    <div>
                        <button type="button" class="btn btn-sm btn-light" data-coreui-toggle="modal" data-coreui-target="#deleteModal">
                            <i class="fa-duotone fa-solid fa-trash"></i>
                        </button>

                        <a href="{{ route('admin.companies') }}" class="btn btn-sm btn-light">
                            <i class="fa-duotone fa-solid fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.companies.update', [$company]) }}" novalidate>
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

                            <div class="col-8">

                                <div class="mb-3">
                                    <label for="name" class="form-label">Bedrijfsnaam</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $company->name }}" required>
                                </div>

                            </div>

                            <div class="col-4">

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" {{ ($company->status === 'active') ? 'selected' : '' }}>Actief</option>
                                        <option value="inactive" {{ ($company->status === 'inactive') ? 'selected' : '' }}>Inactief</option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-12">

                                <div class="mb-3">
                                    <label for="form_url" class="form-label">Formulieren URL</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="form_url" name="form_url" value="{{ route('forms.index', ['company' => $company->uuid]) }}" aria-describedby="copy-addon" required readonly disabled>
                                        <button class="btn btn-outline-primary" type="button" id="copy-addon">
                                            <i class="fa-duotone fa-solid fa-copy"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="col-12 col-md-2">

                                <div class="mb-3">
                                    <label for="zip_code" class="form-label">Postcode</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" placeholder="7711XC" value="{{ $company->zip_code }}">
                                </div>

                            </div>

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="street" class="form-label">Straatnaam</label>
                                    <input type="text" class="form-control" id="street" name="street" placeholder="Wieken" value="{{ $company->street }}">
                                </div>

                            </div>

                            <div class="col-12 col-md-2">

                                <div class="mb-3">
                                    <label for="house_number" class="form-label">Huisnummer</label>
                                    <input type="text" class="form-control" id="house_number" name="house_number" placeholder="12" value="{{ $company->house_number }}">
                                </div>

                            </div>

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="city" class="form-label">Woonplaats</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Nieuwleusen" value="{{ $company->city }}">
                                </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Leveranciers</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-4">

                                <div class="mb-3">
                                    <label for="also_id" class="form-label">ALSO ID</label>
                                    <input type="text" class="form-control" id="also_id" name="also_id" value="{{ $company->also_id }}" >
                                </div>

                            </div>

                            <div class="col-4">

                                <div class="mb-3">
                                    <label for="bitdefender_id" class="form-label">Bitdefender ID</label>
                                    <input type="text" class="form-control" id="bitdefender_id" name="bitdefender_id" value="{{ $company->bitdefender_id }}" >
                                </div>

                            </div>

                            <div class="col-4">

                                <div class="mb-3">
                                    <label for="datto_id" class="form-label">Datto ID</label>
                                    <input type="text" class="form-control" id="datto_id" name="datto_id" value="{{ $company->datto_id }}" >
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <a href="{{ route('admin.companies') }}" class="btn btn-danger text-white">Annuleren</a>

                    </div>

                </form>

            </div>

        </div>
    </div>


    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary-subtle text-white">
                    <span>
                        Abonnementen
                    </span>

                    <div>
                        <button type="button" class="btn btn-sm btn-light" data-coreui-toggle="modal" data-coreui-target="#addSubscriptionModal">
                            <i class="fa-duotone fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="showStoppedSubscriptions">
                        <label class="form-check-label" for="showStoppedSubscriptions">
                            Toon afgelopen abonnementen
                        </label>
                    </div>

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                                <tr class="align-middle">
                                    <th class="bg-body-secondary">Product</th>
                                    <th class="bg-body-secondary">Startdatum</th>
                                    <th class="bg-body-secondary">Einddatum</th>
                                    <th class="bg-body-secondary">Aantal</th>
                                    <th class="bg-body-secondary">Prijs</th>
                                    <th class="bg-body-secondary">Totaal</th>
                                    <th class="bg-body-secondary"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($company->subscriptions as $subscription)
                                    <tr class="align-middle {{ ($subscription->end_date < now()) ? 'stopped d-none' : '' }}">
                                        <td>
                                            <div class="text-nowrap">{{ $subscription->description }}</div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">{{ $subscription->start_date->isoFormat('dddd, D MMMM YYYY') }}</div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">{{ $subscription->end_date->isoFormat('dddd, D MMMM YYYY') }}</div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">{{ $subscription->quantity }}</div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">€ {{ usageNumberFormat($subscription->price) }} p/st</div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">€ {{ usageNumberFormat($subscription->price*$subscription->quantity) }}</div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end">

                                                <button type="button" id="stopSubscriptionButton" class="btn btn-sm btn-secondary me-2" title="Abonnement Stoppen" data-subscription="{{ $subscription->id }}" data-coreui-toggle="modal" data-coreui-target="#stopSubscriptionModal">
                                                    @if ($subscription->end_date < now())
                                                        <i class="fa-duotone fa-solid fa-play text-success"></i>
                                                    @else
                                                        <i class="fa-duotone fa-solid fa-stop text-danger"></i>
                                                    @endif
                                                </button>

                                                <button type="button" id="deleteSubscriptionButton" class="btn btn-sm btn-danger" title="Abonnement Verwijderen" data-subscription="{{ $subscription->id }}" data-coreui-toggle="modal" data-coreui-target="#deleteSubscriptionModal">
                                                    <i class="fa-duotone fa-solid fa-trash text-white"></i>
                                                </button>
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

    <div class="modal fade" id="stopSubscriptionModal" tabindex="-1" aria-labelledby="stopSubscriptionModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Abonnement Stoppen</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.subscriptions.stop', [$company]) }}">
                    @csrf
                    <input type="hidden" name="subscription_id" id="stop_subscription_id">
                    <div class="modal-body">
                        Voer de stopdatum in voor het abonnement. Dit is de datum waarop het abonnement niet meer actief is.

                        <div class="mb-3">
                            <label for="end_date" class="col-form-label">
                                Stopdatum
                            </label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ now()->format('Y-m-d')  }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                        <button type="submit" class="btn btn-danger text-white">Stoppen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteSubscriptionModal" tabindex="-1" aria-labelledby="deleteSubscriptionModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Abonnement Verwijderen</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Weet je zeker dat je dit abonnement wilt verwijderen?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <form method="POST" action="{{ route('admin.subscriptions.destroy', [$company]) }}">
                        @csrf
                        <input type="hidden" name="subscription_id" id="subscription_id">
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Bedrijf Verwijderen</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Weet je zeker dat je dit bedrijf wilt verwijderen?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <form method="POST" action="{{ route('admin.companies.destroy', [$company]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addSubscriptionModal" tabindex="-1" aria-labelledby="addSubscriptionModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Abonnement Toevoegen</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.subscriptions.store', [$company]) }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="description" class="col-form-label">
                                Productomschrijving
                            </label>
                            <input type="text" class="form-control" id="description" name="description" required>
                        </div>

                        <div class="mb-3">
                            <label for="start_date" class="col-form-label">
                                Startdatum
                            </label>
                            <input type="date" class="form-control" id="start_date" name="start_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="end_date" class="col-form-label">
                                Einddatum
                            </label>
                            <input type="date" class="form-control" id="end_date" name="end_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="col-form-label">
                                Aantal
                            </label>
                            <input type="number" class="form-control" id="quantity" name="quantity" value="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="col-form-label">
                                Prijs
                            </label>
                            <input type="decimal" class="form-control" id="price" name="price" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                        @csrf
                        <button type="submit" class="btn btn-danger text-white">Toevoegen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
