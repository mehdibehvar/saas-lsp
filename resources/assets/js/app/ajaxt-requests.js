import { Utils } from './utils.js';

$(function() {
    // Request ajax without form
    $(document).on('click', '[data-jsc=ajax-request]', function (e) {
        e.preventDefault();

        Utils.handleAjaxRequest($(this));
    });

    $(document).on('change', '[data-jsc=ajax-request-onChange]', function (e) {
        e.preventDefault();

        Utils.handleAjaxRequest($(this));
    });

    $(document).on('keyup', '[data-jsc=ajax-request-onkeyup]', function (e) {
        e.preventDefault();

        Utils.handleAjaxRequest($(this));
    });

});
