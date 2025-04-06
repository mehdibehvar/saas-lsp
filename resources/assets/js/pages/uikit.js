export const uiKit = () => {
  $('.fn-listener-target-element-sample').on('uploaded', function (e) {
    console.log('formData');
    console.log(e.detail.formData);
    console.log('media');
    console.log(e.detail.media);

    $('.fn-listener-target-element-sample img').attr('src', e.detail.media.url);
    $('.fn-listener-target-element-sample .inject-sample').append(
      `<div class="col-12 mt-3">
        <a
          class="btn-success w-100 sm"
          target="_blank"
          href="${e.detail.media.url}"
        ><span class="text-primary">دانلود </span>: ${e.detail.media.name}</a>
        <p> <span class="text-primary">url</span>: ${e.detail.media.url}</p>
        <p> <span class="text-primary">id</span>: ${e.detail.media.id}</p>
        <p><span class="text-primary">collection_name</span>: ${e.detail.media.collection_name}</p>
        <p><span class="text-primary">mime_type</span>: ${e.detail.media.mime_type}</p>
      </div>`,
    );
  });
};
