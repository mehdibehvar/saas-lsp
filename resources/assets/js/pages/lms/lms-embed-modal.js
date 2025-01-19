$(function () {
  $(document).on('click', '.btn-export-embed', function (e) {
    let modal = $('#modal-embed');
    modal.css('display', 'flex');

    const formElement = initBaseForm(modal.data('domain')+'/qpay');

    addInputToForm(formElement, createInput('entity_type', $(this).data('entityType'), null, 'hidden'));
    addInputToForm(formElement, createInput('entity_id', $(this).data('entityId'), null, 'hidden'));

    updateTextarea(formElement.outerHTML);

    $('#input-fields input[type="checkbox"]:checked').each(function () {
      $(this).trigger('change');
    });
    $('#input-gateway input[type="radio"]:checked').each(function () {
      $(this).trigger('change');
    });
  });

  $(document).on('change', '#input-fields input[type="checkbox"]', function () {
    let formElement = document.createElement('div');
    formElement.innerHTML = $('#form-input').val();

    const form = formElement.querySelector('form');

    if ($(this).is(':checked')) {
      addInputToForm(form, createInput($(this).attr('name'), null, $(this).data('placeholder'), 'text'));
    } else {
      removeInputFromForm(form, $(this).attr('name'));
    }

    updateTextarea(form.outerHTML)
  });

  $(document).on('change', '#input-gateway input[type="radio"]', function () {
    let formElement = document.createElement('div');
    formElement.innerHTML = $('#form-input').val();

    const form = formElement.querySelector('form');

      const key = $(this).attr('name');
      removeInputFromForm(form, key);
      addInputToForm(form, createInput(key, $(this).val(), $(this).data('placeholder'), 'hidden'));

    updateTextarea(form.outerHTML)
  });

  function addInputToForm(form, input) {
    const button = form.querySelector('button');
    form.insertBefore(input, button);
    const lineBreak = document.createTextNode('\n');
    form.insertBefore(lineBreak, button);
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

  function createInput(name, value, placeholder, type) {
    const input = document.createElement('input');
    input.setAttribute('type', type);
    input.setAttribute('name', name);
    if (value !== null) {
      input.setAttribute('value', value);
    }
    if (placeholder) {
      input.setAttribute('placeholder', placeholder);
    }
    return input;
  }

  function initBaseForm(action) {
    const formElement = document.createElement('form');
    formElement.setAttribute('action', action);

    const lineBreak = document.createTextNode('\n');
    formElement.appendChild(lineBreak);

    const button = document.createElement('button');
    button.textContent = 'ادامه';
    formElement.appendChild(button);

    return formElement;
  }

  function updateTextarea(value) {
    $('#form-copy').attr('data-value', value);
    $('#form-input').val(value).trigger('input');
  }

  $(document).on('input', '#form-input', function (e) {
    $('#form-preview').empty()
    $('#form-preview').append(e.target.value)
  });
});
