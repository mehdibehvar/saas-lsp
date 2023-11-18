export const GalleryUtils = {
    changeScreen: function (gallery, _this) {
        let screenImg = gallery.find('.media-gallery .screen img');

        screenImg.parent().addClass('spinner-center')
        screenImg.attr('src', _this.data('img'));
        gallery.find('.thumbnails .item').removeClass('active');
        _this.parent().addClass('active');
    },
    changedGalleryScreen: function (_this) {
        $(_this).parent().removeClass('spinner-center')
    }
};
