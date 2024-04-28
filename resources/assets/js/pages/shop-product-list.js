$(function () {
    // Filter by Category ID
    $("#category_filter").on('select2:select', function (e) {
        let id = e.params.data.id;
        let href = new URL(window.location.href);
        href.searchParams.set('category', id);
        window.location.href = href.toString();
    });

    // Start Create by Category ID
    $('#start').click(function () {
        let id = $('#category_id').val();
        window.location.href = safe_route('shop.product.add',{category_id:id});
    });
});
