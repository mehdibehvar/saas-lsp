// Global
import './app/utilities/logout.js';
$(document).on('click', '.wizard-cta', function () {
    let _this = $(this),
        wizard = _this.attr("data-wizard"),
        required = _this.parent().parent().find('.required-field');

    if (required.length > 0 && required.val() === '') {
        let label = required.parent().find('label').text();
        toast('فیلد ' + label + ' وارد نشده است.', 'danger');
        return;
    }

    _this.closest('.wizard-item').hide().fadeOut();
    $(wizard).hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
});

$(document).on('click', '.toggle-password', function () {
    let _this = $(this);

    _this.find('i').toggleClass('si-eye si-eye-slash');
    let input = _this.siblings('input');
    if (input.attr('type') == 'password') {
        input.attr('type', 'text');
    } else {
        input.attr('type', 'password');
    }
});

$(document).on('submit','.loading-after-submit',function () {
    $(this).find('.send-code').trigger('focus').addClass('spinner-left')
})

// Auth
transformTag('pre-login', 'form');
transformTag('register-form', 'form');

$('.btn-submit').each(function () {
    let _this = $(this);

    _this.removeClass('d-none');
    _this.parent().find('button.gray-hover').remove();
    _this.parent().find('p.alert-text').remove();
})

$(document).on('click', '.item.right', function () {
    $('.section-auth').addClass('bg-right').removeClass('bg-left');
});

$(document).on('click', '.item.left', function () {
    $('.section-auth').addClass('bg-left').removeClass('bg-right');
});

$(document).ready(function () {
    let input = $('.card-auth input[name=input]').val();
    if (input !== '') {
        updateInputs(input);
    }

    // Reset
    if($('.card-reset input[name=input]').length > 0) {
        $('.card-verification input[name=input]')
            .val($('.card-reset input[name=input]').val())
            .trigger('change');
    }
});

$(document).on('keyup', '.card-auth input[name=input], .card-reset input[name=input]', function () {
    updateInputs($(this).val());
});

$(document).on('change', '.card-auth input[name=input], .card-reset input[name=input]', function () {
    let input = $(this).val();

    updateInputs(input);
    updateInputMessages(input);
});

$(document).on('change', '#verification-user-input', function () {
    updateInputMessages($(this).val());
})

$(document).on('keyup', '.card-reset input[name=input]', function () {
    $('.card-verification input[name=input]').val($(this).val());
});

$(document).on('change', '.card-reset input[name=input]', function () {
    $('.card-verification input[name=input]').val($(this).val());
});

// Verify
$(document).on('keyup', '.verify-email #email', function () {
    onChangeInputUpdate($(this))
});

$(document).on('change', '.verify-email #email', function () {
    onChangeInputUpdate($(this))
});

$(document).on('keyup', '.verify-mobile #mobile', function () {
    onChangeInputUpdate($(this))
});

$(document).on('change', '.verify-mobile #mobile', function () {
    onChangeInputUpdate($(this))
});

$(document).on('click', '.input-edit', function () {
    let group = $(this).parent();

    group.find('input').attr('disabled', false);
    group.find('button[type=submit]').removeClass('d-none');
    group.find('button[type=button]').addClass('d-none');
});

$(document).on('keydown', '.recaptcha-submit', function (e) {
    console.log()
    if (e.key === 'Enter' || e.keyCode === 13) {
        e.preventDefault();
        $(this).closest('form').find('.g-recaptcha').trigger('click');

        return false;
    }
});

let validateMobile = function (mobile) {
    let mobileReg = /^(\+98|0)?9\d{9}$/;

    return mobileReg.test(mobile);
};

let validateEmail = function validateEmail(email) {
    let emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;

    return emailReg.test(email);
};

function updateInputMessages(input) {
    $('.input-messages .message').addClass('d-none')
    if (validateMobile(input)) {
        $('.input-messages .mobile.d-none').removeClass('d-none')
    } else if (validateEmail(input)) {
        $('.input-messages .email.d-none').removeClass('d-none')
    } else {
        $('.input-messages .other.d-none').removeClass('d-none')
    }
}

function transformTag(tagIdOrElem, tagType) {
    let elem = (tagIdOrElem instanceof HTMLElement) ? tagIdOrElem : document.getElementById(tagIdOrElem);
    if (!elem || !(elem instanceof HTMLElement)) {
        return;
    }
    let children = elem.childNodes,
        parent = elem.parentNode,
        newNode = document.createElement(tagType || "span");

    for (let a = 0; a < elem.attributes.length; a++) {
        newNode.setAttribute(elem.attributes[a].nodeName, elem.attributes[a].value);
    }
    for (let i = 0, clen = children.length; i < clen; i++) {
        newNode.appendChild(children[0]); //0...always point to the first non-moved element
    }
    newNode.style.cssText = elem.style.cssText;
    parent.replaceChild(newNode, elem);
}

function updateInputs(input) {
    $('#verification-user-input').val(input).trigger('change');
    $('#reset-verification-input').val(input).trigger('change');
    $('#login-user-input').val(input).trigger('change');
    $('#password-user-input').val(input).trigger('change');
    $('.user-login').text(input).trigger('change');

    $('button.send-code, #reset-btn').each(function (i, elm) {
        let _verificationBtn = $(elm),
            dataTag = JSON.parse(_verificationBtn.attr('data-ajax'));

        dataTag.input = input;
        _verificationBtn.attr('data-ajax', JSON.stringify(dataTag));
    });
}

function onChangeInputUpdate(_this) {
    _this.parent().parent().parent().find('input[type=hidden][name=input]').val(_this.val())
}

// user below function in before or after success action ajax form.
function addInputValue(data) {
    let _this = data.tag,
        dataTag = JSON.parse(_this.attr('data-ajax')),
        input = _this.parent().find('input[name=input]').val();

    dataTag.input = input;
    _this.attr('data-ajax', JSON.stringify(dataTag));
}

function inputUpdate(data) {
    let _this = data.tag;

    _this.find('input').attr('disabled', 'disabled');
    _this.find('button[type=submit]').addClass('d-none');
    _this.find('button[type=button]').removeClass('d-none');
}

function afterSentToken(data) {
    let _this = data.tag,
        form = _this.parent().parent().parent().find('form.verify');

    form.removeClass('d-none');
    form.find('[data-jsc=countdown]').text(parseInt(form.find('[data-jsc=countdown]').data('start')));
}

function failedSentToken(data) {
    let _this = data.tag,
        form = _this.parent().parent().parent().find('form.verify');

    form.removeClass('d-none');
}

function verifyAction(data) {
    let _form = data.tag;

    _form.parent().find('.input-group button').remove();
    _form.parent().find('.input-group').append('<span class="btn text-success fw-700"><i class="si-check-r"></i></span>');
    _form.remove();

    if ($('.verify-mobile > form button[data-jsc=ajax-request]').length == 0 &&
        $('.verify-email > form button[data-jsc=ajax-request]').length == 0) {
        Utils.redirectTo(_form, data.response);
    }
}

function resendVerificationCode(data) {
    let _this = data.tag;

    _this.find('[data-jsc=countdown]').text(120);
}

function submitLoginForm() {
    $('#login-form').trigger('submit');
}

function submitPreLoginForm() {
    // $('#pre-login').trigger('submit');
}

function submitRegisterForm() {
    $('#register-form').trigger('submit');
}

function submitVerificationForm() {
    // $('#verification-form, #reset-verification-form').trigger('submit');
}

function submitResetForm() {
    let form = $('#reset-form'),
        input = form.find('input[name=input]'),
        label = form.find('label').text();

    if (input.length > 0 && input.val() === '') {
        toast('فیلد ' + label + ' وارد نشده است.', 'danger');
        return;
    }

    $('#reset-form').trigger('submit');
}

function submitEmailForm() {
    $('#email-form').trigger('submit');
}

function submitMobileForm() {
    $('#mobile-form').trigger('submit');
}

function sendVerificationCode(elm) {
    let _this = $(elm),
        siteKey = _this.data('sitekey'),
        data = JSON.parse(_this.attr('data-ajax'))

    grecaptcha.ready(function () {
        grecaptcha.execute(siteKey, {action: 'submit'}).then(function (token) {
            data['g-recaptcha-response'] = token;
            _this.attr('data-ajax', JSON.stringify(data));
            _this.removeAttr('onclick');
            _this.attr('data-jsc', 'ajax-request').trigger('click');
        });
    });
}

window.addInputValue = addInputValue;
window.inputUpdate = inputUpdate;
window.afterSentToken = afterSentToken;
window.failedSentToken = failedSentToken;
window.verifyAction = verifyAction;
window.resendVerificationCode = resendVerificationCode;
window.submitLoginForm = submitLoginForm;
window.submitPreLoginForm = submitPreLoginForm;
window.submitRegisterForm = submitRegisterForm;
window.submitVerificationForm = submitVerificationForm;
window.submitResetForm = submitResetForm;
window.submitEmailForm = submitEmailForm;
window.submitMobileForm = submitMobileForm;
window.sendVerificationCode = sendVerificationCode;
