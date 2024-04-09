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
    $('.sticky .toggle-btn, .sticky .toggle-icon').click(function (){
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
