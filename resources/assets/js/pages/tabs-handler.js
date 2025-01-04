$(document).ready(function () {
    $(document).on('click', '.tab-item', function () {        
        let tabSlug = $(this).attr('data-tab');
            let url = new URL(window.location.href);
            url.searchParams.set('tab', tabSlug);
            window.history.pushState({}, '', url);
    });
});
