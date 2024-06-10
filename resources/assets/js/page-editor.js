import { Utils } from "./app/utils.js";
import { initCkeditor } from "./plugins/ckeditor/ckeditor";

$(document).ready(function () {
    jQuery('[data-e]').each(function (index, elm) {
        let _elm = jQuery(elm),
            data = _elm.data('e'),
            mode = _elm.data('mode') ?? 'normal',
            type = data.split(':')[0],
            key = data.split(':')[1],
            html = '<div class="data-e page-editor-btn-icon" data-mode="' + mode + '" data-meta_type="' + type + '" data-key="' + key + '"></div>';

        if (type == 'image' || type == 'video') {
            _elm.after(html);
            _elm.parent().css({position: 'relative'})
        } else {
            _elm.append(html);
            _elm.css({position: 'relative'})
        }
    });
});

$(document).on('click', '.data-e', function (e) {
    e.preventDefault();
    e.stopPropagation();

    let _this = jQuery(this),
        modal = jQuery('#modal-editor'),
        data = _this.data();

    data.route_name = jQuery('meta[name=route_name]').attr('content');
    data.entity_type = jQuery('meta[name=entity_type]').attr('content');
    data.entity_id = jQuery('meta[name=entity_id]').attr('content');
    if (_this.data('mode') == 'just-for-route') {
        data.entity_type = null;
        data.entity_id = null;
    }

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
        data: data,
        method: 'POST',
        headers: {
            Authorization: 'Bearer ' + jQuery('meta[name=user_token]').attr('content'),
        },
        success: function (response) {
            jQuery('#modal-editor').html(response.data.html ?? response.data.data.html);
            Utils.closeAllModals();
            modal.fadeIn(200).css('display', 'flex');
            initCkeditor(
                jQuery('meta[name=uploader_base_url]').attr('content'),
                jQuery('meta[name=storage_jwt_token]').attr('content'),
                jQuery('meta[name=attachment_storage_url]').attr('content'),
                jQuery('meta[name=user_token]').attr('content'),
            );
        },
        error: function (response) {
            alert(response.responseJSON.message);
        }
    })
});


// import './plugins/ckeditor/ckeditor.js'
// import './plugins/highlight/highlight.js'
