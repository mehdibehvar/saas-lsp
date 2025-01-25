$(function () {
  const SELECTORS = {
    MODAL: '#modal-embed',
    FORM_INPUT: '#form-input',
    FORM_PREVIEW: '#form-preview',
    FORM_COPY: '#form-copy',
    INPUT_FIELDS: '#input-fields input[type="checkbox"]',
    INPUT_GATEWAY: '#input-gateway input[type="radio"]'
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


  $(document).on('click', '.btn-export-embed', function (e) {
    try {
      const modal = safeGetElement(SELECTORS.MODAL);
      if (!modal) return;

      const domain = modal.data('domain');
      if (!domain) {
        console.error('Domain data attribute is missing');
        return;
      }

      modal.css('display', 'flex');

      const entityType = $(this).data('entityType');
      const entityId = $(this).data('entityId');

      if (!entityType || !entityId) {
        console.error('Missing required data attributes');
        return;
      }

      const formElement = initBaseForm(`${domain}/qpay`, 'post');

      addInputToForm(formElement, createInput('entity_type', sanitizeHTML(entityType), null, 'hidden'));
      addInputToForm(formElement, createInput('entity_id', sanitizeHTML(entityId), null, 'hidden'));

      updateTextarea(formElement.outerHTML);

      $(SELECTORS.INPUT_FIELDS + ':checked').each(function() {
        $(this).trigger('change');
      });

      $(SELECTORS.INPUT_GATEWAY + ':checked').each(function() {
        $(this).trigger('change');
      });
    } catch (error) {
      console.error('Error in export button handler:', error);
    }
  });

  $(document).on('change', SELECTORS.INPUT_FIELDS, function () {
    let formElement = document.createElement('div');
    formElement.innerHTML = $('#form-input').val();

    const form = formElement.querySelector('form');

    if ($(this).is(':checked')) {
      addInputToForm(form, createInput($(this).attr('name'), null, $(this).data('title'), 'text', true));
    } else {
      removeInputFromForm(form, $(this).attr('name'));
    }

    updateTextarea(form.outerHTML)
  });

  $(document).on('change', SELECTORS.INPUT_GATEWAY, function () {
    let formElement = document.createElement('div');
    formElement.innerHTML = $('#form-input').val();

    const form = formElement.querySelector('form');

      const key = $(this).attr('name');
      removeInputFromForm(form, key);
      addInputToForm(form, createInput(key, $(this).val(), $(this).data('title'), 'hidden'));

    updateTextarea(form.outerHTML)
  });

  function addInputToForm(form, input) {
    if (!form || !input) return;

    const button = form.querySelector('button');
    if (!button) {
      console.warn('Button not found in form');
      form.appendChild(input);
      return;
    }

    form.insertBefore(input, button);
    form.insertBefore(document.createTextNode('\n'), button);
  }

  function removeInputFromForm(form, name) {
    const input = form.querySelector(`input[name="${name}"]`);
    if (input) {
      const nextSibling = input.nextSibling;
      input.remove();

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

      changeCopyValue(value)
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

  $(document).on('input', '#form-input', function (e) {
    $(SELECTORS.FORM_PREVIEW).empty()
    $(SELECTORS.FORM_PREVIEW).append(e.target.value)
    changeCopyValue(e.target.value)
  });
});
