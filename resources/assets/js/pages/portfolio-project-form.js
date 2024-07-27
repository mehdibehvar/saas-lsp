$(function () {
    function fetchAttributes(termId, preselectedIds = []) {
        axios.get(route('core.attribute.api.admin.v3.attribute.all', {
            term_id: termId,
            is_effective_in_price: false,
            template: 'attribute',
        })).then(res => {
            let attributes = res.data.result;
            let attributesList = $("#attributes_list");

            attributesList.empty();
            attributes.forEach(attribute => {
                let isSelected = preselectedIds.includes(attribute.id);
                attributesList.append(new Option(attribute.name_fa, attribute.id, isSelected, isSelected));
            });

            // Trigger change to update select2
            attributesList.trigger('change');
        }).catch(error => {
            console.error('Error fetching attributes:', error);
        });
    }

    // Fetch attributes on page load if a category is already selected
    let initialCategory = $("#category_filter").val();
    let preselectedIds = $("#attributes_list").data('preselected-ids');

    if (typeof preselectedIds === 'string' && preselectedIds.length) {
        preselectedIds = JSON.parse(preselectedIds);
    } else {
        preselectedIds = [];
    }

    if (initialCategory) {
        fetchAttributes(initialCategory, preselectedIds);
    }

    // Fetch attributes when the category is changed
    $("#category_filter").on('select2:select', function (e) {
        let id = e.params.data.id;
        fetchAttributes(id, preselectedIds);
    });
});
