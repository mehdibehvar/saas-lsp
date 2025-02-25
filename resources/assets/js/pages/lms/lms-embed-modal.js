$(function () {
  const SELECTORS = {
    MODAL: '#modal-embed',
    FORM_INPUT: '#form-input',
    FORM_PREVIEW: '#form-preview',
    FORM_COPY: '#form-copy',
    INPUT_FIELDS: '#input-fields input[type="checkbox"]',
    INPUT_GATEWAY: '#input-gateway input[type="radio"]',
    ALERT: '.alert-error',
  };

  const safeGetElement = (selector) => {
    const element = $(selector);
    if (!element.length) {
      console.warn(`Element not found: ${selector}`);
      return null;
    }
    return element;
  };

  const sanitizeHTML = (str) => {
    return String(str).replace(/[&<>"']/g, (match) => {
      const escape = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
      };
      return escape[match];
    });
  };

  const uniqueKeys = $(SELECTORS.FORM_INPUT).data('unique-keys');

  function addElementToForm(form, element) {
    if (!form || !element) return;

    const button = form.querySelector('button');
    if (!button) {
      console.warn('Button not found in form');
      form.appendChild(element);
      return;
    }

    form.insertBefore(element, button);
    form.insertBefore(document.createTextNode('\n'), button);
  }

  function removeElementFromForm(form, type, name) {
    const element = form.querySelector(`${type}[name="${name}"]`);
    if (element) {
      const nextSibling = element.nextSibling;
      element.remove();

      if (nextSibling && nextSibling.nodeType === Node.TEXT_NODE && nextSibling.nodeValue.trim() === '') {
        nextSibling.remove();
      }
    }
  }

  function createInput(name, value, title, type, required = false) {
    const input = document.createElement('input');
    input.setAttribute('type', type);
    input.setAttribute('name', name);
    if (value !== null) {
      input.setAttribute('value', value);
    }
    if (title) {
      input.setAttribute('placeholder', title);
    }
    if (required) {
      input.setAttribute('required', '');
      input.setAttribute("oninvalid", `this.setCustomValidity('لطفاً ${title} را وارد کنید.')`);
      input.setAttribute("oninput", "this.setCustomValidity('')");
    }
    return input;
  }

  function createSelect(name, values, title, required = false) {
    const select = document.createElement('select');
    select.setAttribute('name', name);

    if (required) {
      select.setAttribute('required', '');
      select.setAttribute("oninvalid", `this.setCustomValidity('لطفاً ${title} را انتخاب کنید.')`);
      select.setAttribute("oninput", "this.setCustomValidity('')");
    }

    if (title) {
      const placeholderOption = document.createElement('option');
      placeholderOption.setAttribute('disabled', '');
      placeholderOption.setAttribute('selected', '');
      placeholderOption.setAttribute('hidden', '');
      placeholderOption.textContent = title;
      select.appendChild(placeholderOption);
    }

    Object.entries(values).forEach(([value, label]) => {
      const option = document.createElement('option');
      option.setAttribute('value', value);
      option.textContent = label;
      select.appendChild(option);
    });

    return select;
  }

  function initBaseForm(action, method) {
    const formElement = document.createElement('form');
    formElement.setAttribute('action', action);
    formElement.setAttribute('method', method);

    const lineBreak = document.createTextNode('\n');
    formElement.appendChild(lineBreak);

    const button = document.createElement('button');
    button.textContent = 'ادامه';
    formElement.appendChild(button);

    return formElement;
  }

  function updateTextarea(value) {
    try {
      const formInput = safeGetElement(SELECTORS.FORM_INPUT);

      if (!formInput) return;

      if (value.includes('coupon')) {
        value = value+getScriptCheckCoupon()
      }

      changeCopyValue(value);
      formInput.val(value).trigger('input');
    } catch (error) {
      console.error('Error updating textarea:', error);
    }
  }

  function changeCopyValue(value) {
    try {
      const formCopy = safeGetElement(SELECTORS.FORM_COPY);

      if (!formCopy) return;

      formCopy.attr('data-value', value);
    } catch (error) {
      console.error('Error updating copy value:', error);
    }
  }

  function getScriptCheckCoupon() {
    const { modal, domain } = getModalAndDomain();
    let url = `${domain}/qpay/coupon`;
    return `
<script>
$(document).ready(function() {
    var timeout = null;
    let couponTag = $('form input[name="coupon"]');
    let couponErrorTag = null;

    couponTag.on('input', function() {
        clearTimeout(timeout);
        var couponValue = $(this).val();

        if (couponValue) {
            let data = Object.fromEntries(new FormData($(this).parent().get(0)).entries());
            timeout = setTimeout(function() {
                fetch("${url}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-Requested-With": "XMLHttpRequest",
                        },
                        body: JSON.stringify(data),
                    }).then(response => response.json())
                        .then(json => {
                        if (!couponErrorTag) {
                            couponErrorTag = $('<div id="coupon-error" style="font-size: 12px; display: inline-block;"></div>');
                            couponTag.after(couponErrorTag);
                        }
                        couponErrorTag.text(json.message);
                        if (json.data.valid) {
                            couponErrorTag.css('color', 'green')
                        } else {
                            couponErrorTag.css('color', 'red');
                        }
                    });
            }, 1000);
        } else {
            if (couponErrorTag) {
                couponErrorTag.remove();
                couponErrorTag = null;
            }
        }
    });
});
</script>`;
  }

  function getModalAndDomain() {
    const modal = safeGetElement(SELECTORS.MODAL);
    if (!modal) return null;

    const domain = modal.data('domain');
    if (!domain) {
      console.error('Domain data attribute is missing');
      return null;
    }

    return { modal, domain };
  }

  $(document).on('click', '.btn-export-embed', function () {
    try {
      const { modal, domain } = getModalAndDomain();

      modal.css('display', 'flex');

      const entityType = $(this).data('entityType');
      const entityId = $(this).data('entityId');

      if (!entityType || !entityId) {
        console.error('Missing required data attributes');
        return;
      }

      const formElement = initBaseForm(`${domain}/qpay`, 'post');

      addElementToForm(formElement, createInput('entity_type', sanitizeHTML(entityType), null, 'hidden'));
      addElementToForm(formElement, createInput('entity_id', sanitizeHTML(entityId), null, 'hidden'));

      updateTextarea(formElement.outerHTML);

      $(SELECTORS.INPUT_FIELDS).each(function() {
        if ($(this).data('active-default') === 1) {
          $(this).trigger('change');
        } else {
          this.checked = false
        }
      });

      $(SELECTORS.INPUT_GATEWAY).each(function() {
        if ($(this).data('active-default') === 1) {
          this.checked = true
          $(this).trigger('change');
        }
      });
    } catch (error) {
      console.error('Error in export button handler:', error);
    }
  });

  $(document).on('change', SELECTORS.INPUT_FIELDS, function () {
    let formElement = document.createElement('div');
    formElement.innerHTML = $('#form-input').val();

    const form = formElement.querySelector('form');

    let disableInputs = uniqueKeys;
    if (uniqueKeys.includes(this.name) && $(this).is(':checked')) {
      disableInputs = uniqueKeys.filter(item => item !== this.name);
    }
    if (disableInputs.length > 0) {
      disableInputs.map((name) => $(SELECTORS.INPUT_FIELDS+`[name="${name}"]`).prop('disabled', true))
    }

    if ($(this).is(':checked')) {
      if ($(this).attr('name') !== 'gender') {
        addElementToForm(form, createInput($(this).attr('name'), null, $(this).data('title'), 'text', $(this).data('validate-required') === 1));
      } else {
        addElementToForm(form, createSelect('gender', {'m': 'مرد','f': 'زن'}, 'جنسیت را انتخاب کنید', $(this).data('validate-required') === 1))
      }
    } else {
      if ($(this).attr('name') !== 'gender') {
        removeElementFromForm(form, 'input', $(this).attr('name'));
      } else {
        removeElementFromForm(form, 'select', $(this).attr('name'))
      }
    }

    updateTextarea(form.outerHTML)
  });

  $(document).on('change', SELECTORS.INPUT_GATEWAY, function () {
    let formElement = document.createElement('div');
    formElement.innerHTML = $('#form-input').val();

    const form = formElement.querySelector('form');

    const key = $(this).attr('name');
    removeElementFromForm(form, 'input', key);
    addElementToForm(form, createInput(key, $(this).val(), $(this).data('title'), 'hidden'));

    updateTextarea(form.outerHTML)
  });

  $(document).on('input', '#form-input', function (e) {
    $(SELECTORS.FORM_PREVIEW).empty()
    $(SELECTORS.FORM_PREVIEW).append(e.target.value)
    changeCopyValue(e.target.value)
  });
});
