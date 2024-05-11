$(function () {
    // this function is for images with attribute eager that we don't want have lazy loading
    ///for example <img eager src="{{ asset_url('img/backgrounds/real/aerial1.jpg') }}" alt="">
    $("img[eager]").each(function () {
        $(this).attr("loading", "eager");
    });
});
