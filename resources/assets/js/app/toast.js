export const toast = function (message, type = 'success', ttl = 7000, position = 'top-left') {
    $('body').append('<span class="response-wrapper toast-' + position + ' ' + type + ' active">' + message + '</span>');
    setTimeout(function () {
        $('body > .response-wrapper').fadeOut();
        $('body > .response-wrapper').remove();
    }, ttl);
};