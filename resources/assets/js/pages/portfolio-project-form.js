import axios from "axios";

export const initPortfolio = () => {
    if ($('#category_filter').length===0) {        
            return;
    }
  $(function () {
    const fetchAttributes = (termId, preselectedAttributes = []) => {
      axios
        .get(
          route('core.attribute.api.admin.v3.attribute.all', {
            term_id: termId,
            is_effective_in_price: false,
            template: 'attribute',
          }),
        )
        .then((res) => {
          let attributes = res.data.result;
          let attributesContainer = $('#attributes_list');

          // Clear existing attributes
          attributesContainer.empty();

          attributes.forEach((attribute) => {
            // Find if the current attribute has a preselected value
            let preselected = preselectedAttributes.find(
              (pa) => pa.id === attribute.id,
            );
            let selectedValueId = preselected
              ? preselected.pivot.value_id
              : null;

            // Create dropdown options from attribute values
            let options = attribute.values
              .map(
                (value) =>
                  `<option value="${value.id}" ${selectedValueId === value.id ? 'selected' : ''}>
                            ${value.value_fa}
                        </option>`,
              )
              .join('');

            // Create a new row for each attribute with dropdown populated with options
            let attributeRow = `
                        <div class="col-6">
                            <label>${attribute.name_fa}:</label>
                            <select name="attributes[${attribute.id}]" class="form-control w-100 p-2 attribute-select"
                                    data-attribute-id="${attribute.id}">
                                <option value="">ویژگی را انتخاب کنید...</option>
                                ${options}
                            </select>
                        </div>
                    `;

            // Append the row to the container
            attributesContainer.append(attributeRow);
          });
        })
        .catch((error) => {
          console.error('Error fetching attributes:', error);
        });
    };

    // Fetch attributes on page load if a category is already selected
    let initialCategory = $('#category_filter').val();
    let preselectedAttributes = JSON.parse(
      $('#attributes_list').attr('data-preselected-ids') || '[]',
    );

    if (initialCategory) {
      fetchAttributes(initialCategory, preselectedAttributes);
    }

    // Fetch attributes when the category is changed
    $('#category_filter').on('select2:select', function (e) {
      let id = e.params.data.id;
      fetchAttributes(id, preselectedAttributes);
    });
  });
};
