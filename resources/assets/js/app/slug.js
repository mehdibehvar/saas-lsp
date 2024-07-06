export const slugNormalizer = function (slug) {
    console.log(slug);
    return slug.toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '-');
};

$(function() {
    $(document).on('keyup', '.slugify, input[name=slug]', function (e) {
        $(this).val(toEnNumber(slugNormalizer($(this).val())));
    });

    $(document).on('change', '.slugify, input[name=slug]', function (e) {
        $(this).val(slugNormalizer($(this).val()));
    });

    $('.slugify, input[name=slug]').each(function (index, elm) {
        $(elm).val(slugNormalizer($(elm).val()));
    });
});
