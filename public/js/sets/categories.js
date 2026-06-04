$(document).ready(function() {

    if (Sortable === undefined) {
        alert('Sortable is not loaded');
        return;
    }

    const sortableElement = $('#nestedSortable');

    if (sortableElement.length === 0) {
        return;
    }

    const sortable = new Sortable(document.getElementById('nestedSortable'), {
        group: {
            name: 'shared',
            pull: true,
            put: true
        },
        animation: 150,
        fallbackOnBody: true,
        swapThreshold: 0.65,
        onEnd: function(evt) {
            const listData = getNestedListData();
            document.getElementById('list_structure').value = JSON.stringify(listData);
        }
    });

    const nestedLists = document.querySelectorAll('.nested-list');
    nestedLists.forEach(nestedList => {
        new Sortable(nestedList, {
            group: {
                name: 'shared',
                pull: true,
                put: true
            },
            animation: 150,
        });
    });

    const getNestedListData = () => {
        const serializeList = (el) => {
            const items = [];
            Array.from(el.children).forEach(item => {
                const subList = item.querySelector('ul');
                items.push({
                    id: item.dataset.id,
                    type: item.dataset.type,
                    value: item.dataset.value,
                    children: subList ? serializeList(subList) : []
                });
            });
            return items;
        }
        return serializeList(document.getElementById('nestedSortable'));
    }

    $(document).on('submit', '#password_sets_form', function (e) {
        e.preventDefault();
        const listData = getNestedListData();
        document.getElementById('list_structure').value = JSON.stringify(listData);

        this.submit();
    });

    $(document).on('click', '#refresh_page', function() {
        location.reload();
    });

    const complexityModal = $('#complexityModal');
    const categoryModal = $('#categoryModal');

    $(document).on('click', '#add_category', function() {
        categoryModal.modal('show');
    });

    $(document).on('click', '#save_category', function() {
        const name = $('#category_name').val();

        if (name === '') {
            return;
        }

        const newElement = $('<li class="list-group-item" data-type="category" data-value="' + name + '" data-id="' + name + '"><i class="fa-duotone fa-solid fa-folder me-2"></i><strong>' + name + '</strong></li>');

        sortableElement.append(newElement);

        $('#category_name').val('');

        categoryModal.modal('hide');
    });


    $(document).on('click', '#add_complexity', function() {
        complexityModal.modal('show');
    });

    $(document).on('click', '#save_complexity', function() {
        const selected = $('#complexity').val();
        const selectedText = $('#complexity option:selected').text();

        if (selected === '') {
            return;
        }

        const newElement = $('<li class="list-group-item" data-type="complexity" data-value="' + selectedText + '" data-id="' + selected + '"><i class="fa-duotone fa-solid fa-clipboard-list-check me-2 ms-2"></i>Complexiteit : ' + selectedText + '</li>');

        sortableElement.append(newElement);

        $('#complexity').val('');

        complexityModal.modal('hide');
    });
});
