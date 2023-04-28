jQuery(document).ready(function () {
    jQuery('[data-e]').each(function (index, elm) {
        let _elm = jQuery(elm),
            data = _elm.data('e'),
            type = data.split(':')[0],
            key = data.split(':')[1],
            html = '<div class="data-e btn si-edit-r" data-meta_type="' + type + '" data-key="' + key + '"></div>';

        if (type == 'image' || type == 'video') {
            _elm.after(html);
            _elm.parent().css({position: 'relative'})
        } else {
            _elm.append(html);
            _elm.css({position: 'relative'})
        }
    });
});

jQuery(document).on('click', '.data-e', function (e) {
    e.preventDefault();
    e.stopPropagation();

    let _this = jQuery(this),
        modal = jQuery('#modal-editor'),
        data = _this.data();

    data._token = Utils.getCsrfToken();
    data.route_name = jQuery('meta[name=route_name]').attr('content');
    data.entity_type = jQuery('meta[name=entity_type]').attr('content');
    data.entity_id = jQuery('meta[name=entity_id]').attr('content');

    let wrapper = _this.parent().clone();
    wrapper.find('.data-e').remove();

    if (data.meta_type == 'image') {
        data.image_classes = wrapper.find('img').attr('class');
        data.image_src = wrapper.find('img').attr('src');
        data.image_alt = wrapper.find('img').attr('alt');
    } else if (data.meta_type == 'video') {
        data.video_classes = wrapper.find('video').attr('class');
        data.video_width = wrapper.find('video').attr('width');
        data.video_height = wrapper.find('video').attr('height');
        data.video_src = wrapper.find('video source').attr('src');
    } else {
        data.default_value = wrapper.html();
    }

    jQuery.ajax({
        url: jQuery('meta[name=updateFormUrl]').attr('content'),
        data: _this.data(),
        method: 'POST',
        success: function (response) {
            jQuery('#modal-editor').html(response.data.html);
            Utils.closeAllModals();
            modal.fadeIn(200).css('display', 'flex');
        },
        error: function (response) {
            alert(response.responseJSON.message);
        }
    })
});
