<div class="row">
    <div class="col-12 col-md-12 mt-2">
        <div class="text-uppercase text-body-secondary small border-bottom">
            <strong>Printer Type</strong>
        </div>
    </div>
</div>

<div class="row m-4">

    <div class="col-12 col-md-6">

        <div class="mb-3">

            <label for="printer_brand" class="form-label">Printer Merk</label>

            <div class="input-group mb-3">
                <input type="text" class="form-control d-none" id="new_printer_brand" name="new_printer_brand" placeholder="Printer Merk">
                <select class="form-select" id="printer_brand" name="printer_brand">
                    <option value="">Selecteer</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-secondary" type="button" id="add_printer_brand">
                    <i class="fa-duotone fa-solid fa-plus"></i>
                </button>
            </div>

        </div>

    </div>

    <div class="col-12 col-md-6">

        <div class="mb-3">

            <label for="printer_model" class="form-label">Printer Model</label>

            <div class="input-group mb-3">
                <input type="text" class="form-control d-none" id="new_printer_model" name="new_printer_model" placeholder="Printer Model">
                <select class="form-select" id="printer_model" name="printer_model">
                    <option value="">Selecteer</option>
                </select>
                <button class="btn btn-outline-secondary" type="button" id="add_printer_model">
                    <i class="fa-duotone fa-solid fa-plus"></i>
                </button>
            </div>

        </div>

    </div>

    <div class="col-12 col-md-6 d-none add_new_model">

        <div class="mb-3">
            <label for="printer_driver" class="form-label">
                Printer Driver <span class="small text-muted">(zip)</span>
            </label>
            <input type="file" accept=".zip" class="form-control" id="new_printer_driver" name="new_printer_driver" placeholder="Printer Driver">
            <input type="hidden" id="printer_driver" name="printer_driver">
        </div>

    </div>

    <div class="col-12 col-md-6 d-none add_new_model">

        <div class="mb-3">
            <label for="new_printer_inf_file" class="form-label">
                Driver INF Bestand
            </label>

            <select class="form-select" id="new_printer_inf_file" name="new_printer_inf_file">
                <option value="">Selecteer Driver</option>
            </select>

            <input type="hidden" id="printer_inf_file" name="printer_inf_file">

        </div>

    </div>

</div>

<div class="row">
    <div class="col-12 col-md-12 mt-2">
        <div class="text-uppercase text-body-secondary small border-bottom">
            <strong>Printer Configuratie</strong>
        </div>
    </div>
</div>

<div class="row m-4">

    <div class="col-12 col-md-6">

        <div class="mb-3">
            <label for="printer_name" class="form-label">Printer Naam</label>
            <input type="text" class="form-control" id="printer_name" name="printer_name" placeholder="Printer Naam" required>
        </div>

    </div>

    <div class="col-12 col-md-6">

        <div class="mb-3">
            <label for="printer_location" class="form-label">
                Printer Locatie <span class="small text-muted">(optioneel)</span>
            </label>
            <input type="text" class="form-control" id="printer_location" name="printer_location" placeholder="Kantoor beneden">
        </div>

    </div>

    <div class="col-12 col-md-6">

        <div class="mb-3">
            <label for="printer_ip" class="form-label">Printer IP</label>
            <input type="text" class="form-control ip-address" id="printer_ip" name="printer_ip" placeholder="Printer IP" required>
        </div>

    </div>

    <div class="col-12 col-md-6">

        <div class="mb-3">
            <label for="printer_mac" class="form-label">
                Printer MAC Adres <span class="small text-muted">(optioneel)</span>
            </label>
            <input type="text" class="form-control" id="printer_mac" name="printer_mac" placeholder="MAC Adres">
        </div>

    </div>

    <div class="col-12 col-md-6">

        <div class="mb-3">
            <label for="printer_drawer" class="form-label">
                Printer Lade
            </label>
            <input type="number" class="form-control" id="printer_drawer" name="printer_drawer" min="1" value="1" placeholder="Printer Lade">
        </div>

    </div>

    <div class="col-12 col-md-6">

        <div class="mb-3">
            <label for="printer_status" class="form-label">
                Printer Status
            </label>
            <select class="form-select" id="printer_status" name="printer_status" required>
                <option value="">Selecteer</option>
                <option value="online">Online</option>
                <option value="offline">Offline</option>
            </select>
        </div>

    </div>

</div>

@section('scripts')

    <script src="{{ asset('vendors/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('js/printerservice/printer.js') }}"></script>

@endsection
