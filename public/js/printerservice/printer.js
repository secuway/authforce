$(document).ready(function() {

    const _token = $('[name="csrf-token"]').attr('content');
    const bearerToken = 'Bearer ' + $('meta[name="api-token"]').attr('content');

    $(document).on('change', '#new_printer_driver', function(event) {
        const driver = event.target.files[0];

        if (!driver) return;

        if (typeof JSZip === 'undefined') {
            console.error('JSZip is not available');
            return;
        };

        const zip = new JSZip();
        const selectElement = $('#new_printer_inf_file');

        zip.loadAsync(driver).then(function (zip) {
            let infFiles = [];

            zip.forEach(function (relativePath, zipEntry) {
                if (zipEntry.dir === false && relativePath.endsWith('.inf')) {
                    infFiles.push(zipEntry);
                }
            });

            if (infFiles.length === 0) {
                selectElement.empty();
                selectElement.append('<option value="">Geen INF bestanden gevonden</option>');
                selectElement.addClass('is-invalid');
            } else {

                selectElement.empty();
                selectElement.append('<option value="">Selecteer bestand</option>');
                selectElement.removeClass('is-invalid');

                infFiles.forEach(function (file) {
                    selectElement.append(`<option value="${file.name}">${file.name}</option>`);
                });
            }

        })

    });

    const newPrinterModel = () => {
        $('#printer_model').toggleClass('d-none');
        $('#new_printer_model').toggleClass('d-none');

        $('#add_printer_model').find('i').toggleClass('fa-plus fa-times');
        $('.add_new_model').toggleClass('d-none');
    }

    $(document).on('click', '#add_printer_brand', function (event) {
        $('#printer_brand').toggleClass('d-none');
        $('#new_printer_brand').toggleClass('d-none');

        $('#add_printer_brand').find('i').toggleClass('fa-plus fa-times');

        newPrinterModel();
    });

    $(document).on('click', '#add_printer_model', function (event) {

        if ($('#new_printer_brand').hasClass('d-none')) {
            newPrinterModel();
        }
    });

    $(document).on('change', '#printer_brand', async function (event) {
        const brandId = $(this).val();
        const selectElement = $('#printer_model');

        try {

            const response = await fetch('/api/v1/printers/models/' + brandId, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': _token,
                    'Authorization': bearerToken
                },
            });

            if (response.ok) {

                let data = await response.json();

                selectElement.empty();
                selectElement.append('<option value="">Selecteer model</option>');

                data.forEach(function (model) {
                    selectElement.append(`<option value="${model.id}">${model.name}</option>`);
                });

            } else {
                console.error('Error:', response);
            }

        } catch (error) {
            console.error('Error:', error);
        }

    });

});
