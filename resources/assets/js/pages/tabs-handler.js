$(document).ready(function () {
    $('.tab-item').on('click', function () {
        let tabSlug = $(this).attr('data-tab');
            let url = new URL(window.location.href);
            url.searchParams.set('tab', tabSlug);
            window.history.pushState({}, '', url);
    });
});
