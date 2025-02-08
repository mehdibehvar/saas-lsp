$(function () {
  $(document).on('click', '.btn-export-embed', function (e) {
    let modal = $('#modal-embed');
    modal.css('display', 'flex');
    loadModal(modal.data('domain'), $(this).data('slug'))
  });

  function loadModal(domain, slug) {
    const linkValue = `${domain}/form/${slug}`;
    const iframeValue = `<iframe src='${domain}/form/${slug}' style='width:-webkit-fill-available;height:-webkit-fill-available;'></iframe>`;
    const formValue = `<form action='#'>
<input type="text">
<button type="submit">تایید</button>
</form>`;

    $('#link-input').val(linkValue)
    $('#iframe-input').val(iframeValue)
    $('#form-input').val(formValue)
    setValue('#link-preview', linkValue)
    setValue('#iframe-preview', iframeValue)
    setValue('#form-preview', formValue)
  }

  function setValue(id, value) {
    $(id).empty();
    $(id).append(value);
  }

  $(document).on('input', '#link-input', function (e) {
    setValue('#link-preview', e.target.value)
  });

  $(document).on('input', '#iframe-input', function (e) {
    setValue('#iframe-preview', e.target.value)
  });

  $(document).on('input', '#form-input', function (e) {
    setValue('#form-preview', e.target.value)
  });
});
