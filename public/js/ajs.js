$(document).ready(function () {

    $(document).on('submit', '[data-ajs=ajax-form]', function (e) {
        e.preventDefault();

        let _form = $(this),
            formData = new FormData(_form[0]);

        _form.find('button[type=submit]').addClass('spinner-left');
        _form.find('.invalid-feedback').remove()

        $.ajax({
            url: _form.attr('action'),
            method: _form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                _form.find('button[type=submit]').removeClass('spinner-left');
                ajsUtil.afterSuccessAction(_form, response);
            },
            error: function (response) {
                _form.find('button[type=submit]').removeClass('spinner-left');
                _form.find('input[type=text]').addClass('is-invalid');
                Utils.dumpErrors(response.responseJSON);
            },
        })
    });

    $(document).on('click', '[data-ajs=ajax-request]', function (e) {
        e.preventDefault();

        let _this = $(this),
            formData = _this.data('ajax');

        // _form.find('button[type=submit]').addClass('spinner-left');
        // _form.find('.invalid-feedback').remove()

        $.ajax({
            url: formData.route,
            method: formData.method ?? 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                ajsUtil.afterSuccessAction(_this, response);
            },
            error: function (response) {
                Utils.dumpErrors(response.responseJSON);
            },
        });
    });

    $(document).on('keyup', '.jump-next-input', function (e) {
        e.preventDefault();

        let _this = $(this),
            val = _this.val();

        //shift was down when tab was pressed
        if (e.shiftKey && e.keyCode == 9) {
            _this.val('')
            ajsUtil.updateOtpInput();
            return;
        }

        // backspace
        if (e.which == 8) {
            let prev = _this.prev('.jump-next-input');
            if (prev.length > 0) {
                prev.focus().val('');
            } else {
                _this.prevUntil('.jump-next-input').prev('.jump-next-input').focus().val('');
            }

            ajsUtil.updateOtpInput();
            return;
        }

        if (!$.isNumeric(val)) {
            _this.val('');
            return false;
        }

        let next = $(this).next('.jump-next-input');
        if (next.length > 0) {
            next.focus();
        } else {
            _this.nextUntil('.jump-next-input').next('.jump-next-input').focus();
        }
        ajsUtil.updateOtpInput();
    });
});

const ajsUtil = {
    afterSuccessAction: function (elm, response) {
        switch (elm.data('after-success')) {
            case 'wizard':
                elm.closest('.wizard-item').hide().fadeOut();
                let wizard = elm.attr("data-wizard");
                $(wizard).hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
                $('[data-ajs=countdown]').text(parseInt($('[data-ajs=countdown]').data('start')))
                break;
            case 'refresh':
                let redirect_to = window.location.href,
                    customUrl = elm.find('input[name=backurl]').val();

                if (Utils.isURL(customUrl)) {
                    redirect_to = customUrl
                }
                if (response.data && response.data.backUrl) {
                    redirect_to = response.data.backUrl
                }
                setTimeout(function () {
                    location.replace(redirect_to);
                }, 700)
                break;
        }
    },
    updateOtpInput: function () {
        let otpInput = $('input[name=otp]');
        otpInput.val('');

        $('form input.jump-next-input').each(function (index, elm) {
            if (elm.value) {
                otpInput.val(otpInput.val()+elm.value)
            }
        })
    }
};
