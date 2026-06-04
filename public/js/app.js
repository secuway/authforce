$(document).ready(function() {

    const alertElement = $('.alert');
    const _token = $('[name="csrf-token"]').attr('content');
    const bearerToken = 'Bearer ' + $('meta[name="api-token"]').attr('content');
    let copyValue = '';

    const formatDutchZipCode = (zipCode) => {
        zipCode = zipCode.replace(/[^0-9A-Z]/gi, '');

        const digits = zipCode.slice(0, 4);
        const letters = zipCode.slice(4, 6).toUpperCase();

        return digits + letters;
    }

    $(window).on('focus', function() {
        if (copyValue !== '') {
            try {
                navigator.clipboard.writeText('').then(function() {
                    copyValue = '';
                    console.log('Clipboard cleared');
                });
            } catch (error) {
                console.error('Error:', error);
            }
        }
    });

    $(document).on('input', '#zip_code', function () {
        const formattedValue = formatDutchZipCode($(this).val());
        $(this).val(formattedValue);
    });

    $(document).on('input', '#set_zip_code', function () {
        const formattedValue = formatDutchZipCode($(this).val());
        $(this).val(formattedValue);
    });

    $(document).on('input', 'input, select', function() {
       if ($(this).hasClass('is-invalid')) {
           $(this).removeClass('is-invalid');
       }
    });

    $(document).on('click', '#passwordModalCopy', function() {
        let value = $('#passwordModalValue').val();

        navigator.clipboard.writeText(value).then(function() {
            const iconHtml = '<i class="fa-duotone fa-solid fa-copy"></i>';
            const copiedHtml = '<i class="fa-duotone fa-solid fa-check"></i>';

            $('#passwordModalCopy').html(copiedHtml);

            setTimeout(function() {
                $('#passwordModalCopy').html(iconHtml);
            }, 2000);

        }, function(err) {
            console.error('Error:', err);
        });
    });

    $(document).on('click', '#generate_password_set', function () {
        let setId = $('#password_set').find(':selected').val();
        let zipCode = $('#set_zip_code').val();
        let houseNumber = $('#set_house_number').val();
        let addition = $('#set_house_addition').val();

        let valid = true;

        if (setId === '') {
            $('#password_set').addClass('is-invalid');
            valid = false;
        }

        if (zipCode === '') {
            $('#set_zip_code').addClass('is-invalid');
            valid = false;
        }

        if (houseNumber === '') {
            $('#set_house_number').addClass('is-invalid');
            valid = false;
        }

        if (!valid) {
            return;
        }

        addition = (addition === '') ? 'false' : addition;

        let baseUrl = $(this).data('baseurl');

        let fullUrl = baseUrl + '/' + zipCode + '/' + houseNumber + '/' + addition + '/' + setId;

        window.open(fullUrl, '_blank');

    });

    $(document).on('click', '#refreshUsageData', async function () {
        let month = $('#usageMonth').val();
        let year = $('#usageYear').val();

        let syncForm = $('#syncUsageForm');
        let syncLoader = $('#syncUsageLoader');
        let syncSuccess = $('#syncUsageSuccess');
        let syncMessage = $('#syncUsageMessage');
        let syncError = $('#syncUsageError');
        let syncErrorMessage = $('#syncUsageErrorMessage');


        try {

            syncForm.hide();
            syncLoader.show();

            const response = await fetch('/api/v1/usage/sync', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': _token,
                    'Authorization': bearerToken
                },
                body: JSON.stringify({
                    month: month,
                    year: year
                })
            });

            if (response.ok) {

                let data = await response.json();
                syncMessage.html(data.message);
                syncLoader.hide();
                syncSuccess.show();

                $('#refreshUsageData').hide();
                $('#readyCloseButton').show();

            }


        } catch (e) {
            console.error('Error:', e);
            syncErrorMessage.html(e.message);
            syncLoader.hide();
            syncError.show();
        }

    });

    $(document).on('click', '#readyCloseButton', function () {
        setTimeout(function() {
            window.location.reload();
        }, 2000);
    })

    $(document).on('click', '#generate_password', async function() {

        let ruleId = $('#complexity').find(':selected').val();
        let field = $('#field').val();

        let valid = true;

        if (field === '') {
            $('#field').addClass('is-invalid');
            valid = false;
        }

        if (!valid) {
            return;
        }

        try {
            const response = await fetch('/api/v1/generate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': _token,
                    'Authorization': bearerToken
                },
                body: JSON.stringify({
                    ruleId: ruleId,
                    field: field,
                })
            });

            if (response.ok) {

                let data = await response.json();

                $('#passwordModalValue').val(data.password);
                $('#passwordModal').modal('show');

            } else {
                console.error('Error:', response);
            }

        } catch (error) {
            console.error('Error:', error);
        }

    });

    $(document).on('click', '#refresh_categories', function(e) {
        e.preventDefault();
        e.stopPropagation();
       $(this).find('.fa-arrows-rotate').addClass('fa-spin');
    });

    $(document).on('click', '#display_password', function(e) {
        let type = $('#password').attr('type');
        if (type === 'password') {
            $('#password').attr('type', 'text');
            $(this).find('.fa-eye').removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $('#password').attr('type', 'password');
            $(this).find('.fa-eye-slash').removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    $(document).on('dblclick', '.copy-pointer', function (e) {
        e.preventDefault();

        $(this).find('.password-display').show();

        setTimeout(() => {
            $(this).find('.password-display').hide();
        }, 15000);
    });

    $(document).on('dblclick', '#passwordModalCopy', function (e) {
        e.preventDefault();

        $('#passwordModalValue').attr('type', 'text');

        console.log('Password field type changed to text');

        setTimeout(function() {
            $('#passwordModalValue').attr('type', 'password');
        }, 15000);
    });

    $(document).on('click', '.copy-pointer', function (e) {
        e.preventDefault();
        const el = $(this)
        copyValue = $(this).data('copy');

        el.find('.fa-clipboard-list-check').removeClass('fa-clipboard-list-check').addClass('fa-clipboard-check');

        try {
            navigator.clipboard.writeText(copyValue).then(function () {
                console.log('Copied to clipboard');
            });
        } catch (error) {
            console.error('Error:', error);
        }

        setTimeout(() => {
            el.find('.fa-clipboard-check').removeClass('fa-clipboard-check').addClass('fa-clipboard-list-check');
        }, 2500)

        //15 seconds to show the copied icon
        setTimeout(() => {
            try {
                navigator.clipboard.writeText('').then(function() {
                    copyValue = '';
                    console.log('Clipboard cleared');
                });
            } catch (error) {
                console.error('Error:', error);
            }

        }, 15000);
    })

    $(document).on('change', '#show_expired', function() {
        let show = $(this).is(':checked');

        if (show) {
            $('.expired').removeClass('d-none');
        } else {
            $('.expired').addClass('d-none');
        }

    });

    $(document).on('click', '#deleteSubscriptionButton', function() {
        let subscriptionId = $(this).data('subscription');
        $('#subscription_id').val(subscriptionId);
    });

    $(document).on('click', '#stopSubscriptionButton', function() {
        let subscriptionId = $(this).data('subscription');
        $('#stop_subscription_id').val(subscriptionId);
    });

    $(document).on('click', '#showStoppedSubscriptions', function() {
        let show = $(this).is(':checked');

        if (show) {
            $('.stopped').removeClass('d-none');
        } else {
            $('.stopped').addClass('d-none');
        }
    })

    $(document).on('input', '.ip-address', function() {
        let input = $(this).val();

        input = input.replace(/[^0-9.]/g, '');

        const parts = input.split('.');

        for (let i = 0; i < parts.length; i++) {
            if (parts[i].length > 3) {
                parts[i] = parts[i].substring(0, 3);
            }

            if (parseInt(parts[i]) > 255) {
                parts[i] = '255';
            }
        }

        $(this).val(parts.slice(0, 4).join('.'));
    });

    // Show alert message
    if (alertElement.length > 0) {
        alertElement.fadeTo(500, 1);
    }
    setTimeout(function() {
        alertElement.fadeTo(500, 0).slideUp(500, function(){
            $(this).remove();
        });
    }, 5000);

    const tableElement = $('.dataTable');

    const tableLanguage = {
        "processing":   "Bezig...",
        "search":       "Zoeken:",
        "lengthMenu":   "Toon _MENU_ resultaten",
        "info":         "Toont _START_ tot _END_ van _TOTAL_ resultaten",
        "infoEmpty":    "Geen resultaten beschikbaar",
        "infoFiltered": "(gefilterd uit _MAX_ totale resultaten)",
        "infoPostFix":  "",
        "loadingRecords": "Laden...",
        "zeroRecords":  "Geen overeenkomende resultaten gevonden",
        "emptyTable":   "Geen gegevens beschikbaar in deze tabel",
        "paginate": {
            "first":    "Eerste",
            "previous": "Vorige",
            "next":     "Volgende",
            "last":     "Laatste"
        },
        "aria": {
            "sortAscending":  ": activeer om kolom oplopend te sorteren",
            "sortDescending": ": activeer om kolom aflopend te sorteren"
        }
    }

    if (tableElement.length > 0) {
        tableElement.DataTable({
            "order": [[ 1, "asc" ]],
            "lengthMenu": [ 10, 25, 50, 100 ],
            "pageLength": 10,
            "responsive": true,
            "autoWidth": false,
            "searching": true,
            "paging": true,
            "info": true,
            "ordering": true,
            "language": tableLanguage
        });
    }

    let forms = document.querySelectorAll('.needs-validation');

    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        });



    $(document).on('change', '#toggle-all', function() {
        let isChecked = $(this).is(':checked');

        $('.event-checkbox').prop('checked', isChecked);
    });

    $(document).on('input', '#event-filter', function() {
        const rows = $('.event-row');
        const filterValue = $(this).val().trim().toLowerCase();

        rows.each(function() {

            const eventType = $(this)[0].innerText.toLowerCase();

            if (eventType.includes(filterValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

    });

    $(document).on('click', '.show-more-tr', function () {
        $(this).next('tr.show-more-tr-details').toggle();
    })

});
