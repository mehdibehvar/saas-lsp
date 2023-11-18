import { GalleryUtils } from './gallery-utils';

$(function() {
    // Gallery
    $(document).on('click', '[data-jsc=gallery]', function (e) {
        let gallery = $(this);

        // when click on thumbnails
        if ($(e.target).is('.thumbnails .item img')) {
            let _this = $(e.target);

            GalleryUtils.changeScreen(gallery, _this)
        }

        // when click on prev
        if ($(e.target).is('.control .prev')) {
            let current = gallery.find('.thumbnails .item.active'),
                _this = current.prev().find('img');
            if (_this.length == 0) {
                _this = gallery.find('.thumbnails .item:last-of-type img')
            }

            GalleryUtils.changeScreen(gallery, _this)
        }

        // when click on next
        if ($(e.target).is('.control .next')) {
            let current = gallery.find('.thumbnails .item.active'),
                _this = current.next().find('img');
            if (_this.length == 0) {
                _this = gallery.find('.thumbnails .item:first-of-type img')
            }

            GalleryUtils.changeScreen(gallery, _this)
        }
    });
    $('[data-jsc=gallery] .screen').removeClass('spinner-center');
});