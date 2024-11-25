import { initCkeditor } from '../../plugins/ckeditor/ckeditor.js';
import { request } from './httpClient/httpClient';
import { endLoading, startLoading } from './loading.js';
import { messages } from './static-messages.js';

const addFeatureForm = $('#add_feature');
const saveBtn = addFeatureForm.find("button[type='submit']");

const handleSubmit = async (url, method, formPayload) => {
  try {
    const response = await request(method, url, formPayload);
    if (response.status === true || response.success || response.status === 200) {
      toast('با موفقیت انجام شد', 'success');
      endLoading(saveBtn);
    } else {
      endLoading(saveBtn);
      toast(response.message.text, 'danger');
    }
  } catch (error) {
    endLoading(saveBtn);
    console.log(error);
    toast(error.message ? error.message : 'خطایی رخ داده', 'danger');
  }
};
export const initAddFeature=()=>{
if (addFeatureForm.length > 0) {
    const featureTemplate = $('#feature-template');
    const featuresContent = $('#features-content');

    function initializeSelect2(selectElement) {
      selectElement.select2({});
      selectElement.on('select2:select', function (e) {
        let option = e.params.data;
        let featureItem = selectElement.closest('.feature-item');
        featureItem.find('.feature-label').text(option.text);
        featureItem.data('type', option.element.value);
      });
    }

    $(document).on('click', '#add-feature', function (e) {
      e.preventDefault();
      let newFeature = featureTemplate
        .clone()
        .removeClass('d-none')
        .removeAttr('id')
        .addClass('bg-success-10');
      let currentSelect = newFeature.find('.feature-select2');
      initializeSelect2(currentSelect);
      featuresContent.append(newFeature);
    });

    $(document).on('click', '.delete-feature', function (e) {
      e.preventDefault();
      $(this).closest('.feature-item').remove();
    });

    $(document).on('click', '#add-supervisor', function () {
      let selectedUser = $('#supervisors_user_id').select2('data');
      let selectedType = $('#supervisor-type').select2('data');
      if (selectedUser.length === 0) {
        toast(messages.SELECT_USER, 'danger');
        return;
      }
      let newRow = `<div class="list-row grid mx-0">
                                      <div class="content mx-0">
                                          <div class="scrollable">
                                          <input type="hidden" name="supervisors[user_id]" value="${selectedUser[0].id}">
                                          <input type="hidden" name="supervisors[type]" value="${selectedType[0].id}">
                                              <div class="list-col sm">
                                                  <span class="title">${selectedUser[0].displayName}</span>
                                                  <span class="subtitle">${selectedType[0].text}</span>
                                              </div>
                                              <a href="#" class="row-icon ha-show btn-circle sm si-trash remove-supervisor"></a>
                                          </div>
                                      </div>
                                  </div>`;
      $('#supervisor-container').append(newRow);
    });

    $('#supervisor-container').on('click', '.remove-supervisor', function () {
      $(this).closest('.list-row').remove();
    });

    $(function () {
        const url = addFeatureForm.attr('action');
        const method = addFeatureForm.attr('method');
        const featuresContent = $('#features-content');
        let formData = {};

        addFeatureForm.on('submit', async function (e) {
          e.preventDefault();
          const inputs = addFeatureForm.find('input[class="ordinary"]');
          const isMain = addFeatureForm.find('input[type="checkbox"]').is(':checked');
          const parent_id = addFeatureForm.find('#parent').val();
          const city_id = addFeatureForm.find('#city').val();
          const unique_id = addFeatureForm.find('input[name=unique_id]').val();
          let supervisors = getSupervisorsData();
          initCkeditor();
          const description = addFeatureForm.find('textarea').val();
          try {
            startLoading(saveBtn);
            const featureItems = featuresContent.find('.feature-item');

            inputs.each(function () {
              let inputValue = $(this).val();
              let inputName = $(this).attr('name');
              const inputObject = {
                [inputName]: inputValue,
              };
              formData = {
                ...formData,
                ...inputObject,
                description,
                isMain,
                parent_id,
                city_id,
                supervisors,
                unique_id,
              };
            });

            if (featureItems.length > 0) {
              featureItems.each(function (index, e) {
                const typeSelect = $(this).find('#feature-type').val();
                const inputs = $(this).find('input');
                let typeObject = {};
                inputs.each(function () {
                  const inputValue = $(this).val();
                  const inputName = $(this).attr('name');
                  typeObject = {
                    ...typeObject,
                    [inputName]: inputValue,
                    type: typeSelect,
                  };
                });
                const featureObject = {
                  [`${typeSelect}-${index}`]: { ...typeObject },
                };
                formData = { ...formData, ...featureObject };
              });
            }
            console.log(formData);

            await handleSubmit(url, method, formData);
          } catch (error) {
            endLoading(saveBtn);
            console.log(error);
          }
        });
      });
}
}



function getSupervisorsData() {
  let supervisorsData = [];
  $('#supervisor-container .list-row').each(function () {
    let userId = $(this)
      .find("input[name^='supervisors']")
      .filter("[name$='[user_id]']")
      .val();
    let type = $(this)
      .find("input[name^='supervisors']")
      .filter("[name$='[type]']")
      .val();
    supervisorsData.push({ user_id: userId, type: type });
  });
  return supervisorsData;
}
