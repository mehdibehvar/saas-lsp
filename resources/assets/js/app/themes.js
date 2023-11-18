$(function() {
    $(document).on('click', '.theme-switcher', function () {
        let _this = $(this),
            value;
        if (_this.hasClass('si-moon-r')) {
            value = 'dark';
            _this.removeClass('si-moon-r').addClass('si-sun-r');
        } else {
            value = 'light';
            _this.removeClass('si-sun-r').addClass('si-moon-r');
        }

        setCookie('themeMode', value, new Date().getTime() + (10 * 365 * 24 * 60 * 60 * 1000), '/');
        location.reload();
    });
});