import { Utils } from "./utils";

$(function() {
    $(document).on('click', 'body', function (e) {
        Utils.closeAllDropdown();

        // stable
        if ($(e.target).is('.modal')) {
            Utils.closeNotStableModals();
        }
    });

    $(document).on('click', '[data-jsc=dropdown], .dropdown', function (e) {
        e.stopPropagation();

        $(this).toggleClass('show');
    });
});