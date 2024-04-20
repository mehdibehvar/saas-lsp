import '../../js/app/utils.js';

import '../../js/app/ajax-form.js';

import '../../js/app/ajaxt-requests.js';

import '../../js/app/attachment.js';

import '../../js/app/uploader.js';

import '../../js/app/toast.js';

$(document).ready(function() {
    //tabs
    $('.tabs > *').eq(0).addClass('active');
    $('.tabs > *').click(function(e) {
        e.preventDefault();
        var content = $(this).data('target');
        $(this).addClass('active');
        $(this).siblings().removeClass('active');
        $(content).addClass('active')
        $(content).siblings('.tab-content').removeClass('active');
    });

    //sticky
    $(document).on('click', '.sticky .toggle-btn, .sticky .toggle-icon',function (){
        $(this).closest('.sticky').find('.content').toggleClass('show')
    });

    //accordion
    $(document).on('click', '.accordions .accordion .header', function () {
        let _this = $(this);
        _this.closest('.accordion').toggleClass('expanded');
        $('.accordions .accordion').not(_this.closest('.accordion')).removeClass('expanded');
    });

    $('.video .cover').click(function (){
        $(this).parent().find('video').trigger('play');
        $(this).remove()
    });

    $('.base-content').css('max-height', (window.innerHeight + "px"));

});
