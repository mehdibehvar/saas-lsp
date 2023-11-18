export const slugNormalizer = function (slug) {
    return slug.toLowerCase()
        .replace(/[-,\,,|,?,*,&,%,(,),!,@,#,^,$,_,\s]{1,}/g, '-');
};

$(function() {
    $(document).on('keyup', '.slugify, input[name=slug]', function (e) {
        $(this).val(toEnNumber(slugNormalizer($(this).val())));
    });

    $(document).on('change', '.slugify, input[name=slug]', function (e) {
        $(this).val($(this).val().replace(/^-+|-+$/gm, ''));
    });

    $('.slugify, input[name=slug]').each(function (index, elm) {
        $(elm).val(slugNormalizer($(elm).val()))
    });
});