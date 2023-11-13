$(document).ready(function ($) {

    $('.sticky-action .action-btn').click(function (){
        $(this.parentNode).toggleClass('show');
    });
    $('body').on('click',function(event) {
        if (!$(event.target).is('.sticky-action,.sticky-action *,.pdp-default,.pdp-default *,.yearSelect,.yearSelect *,.monthSelect,.monthSelect *,.pdp-header, .pdp-header *, .pdp-footer, .pdp-footer *')) {
            $(".sticky-action").removeClass("show");
        }
    });
    $(".js-redirect").click(function(e) {
        e.preventDefault();
        window.location = $(this).data("link");
    });

    $('.filter-btn').click(function (){
        $('.filter-content').toggleClass('d-none')
    })

    // Open/close dropdown in list row
    $('.list-row .scrollable .dropdown').click(function (){
        $('.list-row .scrollable .dropdown').not(this).removeClass('show')
        listRowDropDown($(this))
    });
    $(window).scroll(function () {
        listRowDropDown()
    });
    $('.list-row .scrollable').scroll(function () {
        listRowDropDown()
    });
    circleCountDown()

})
function circleCountDown(){
    $(".countdown-circle").each(function() {
        if(!$(this).hasClass('d-none')){
            let element = $(this);
            let countdownNumberEl = $(this).find('.number');
            let time = $(this).data('time');
            let icon = $(this).data('icon');
            let countdown = time;
            countdownNumberEl.text(countdown);
            let timer = setInterval(function() {
                if(countdown>1 && !element.hasClass('finished')){
                    countdown = --countdown <= 0 ? time : countdown;
                    countdownNumberEl.text(countdown);
                }else{
                    element.css('--time','0').addClass('finished');
                    countdownNumberEl.text('').addClass('icon').addClass(icon);
                    clearInterval(timer);
                    if(typeof window[element.data('finished-fn')] == "function"){
                        window[element.data('finished-fn')].call();
                    }
                }
            }, 1000);
        }
    });
}
function listRowDropDown(listRowTarget){
    let listRow
    if(listRowTarget){
        listRow = listRowTarget;
    }else{
        listRow = $('.list-row .scrollable .dropdown.show');
    }

    let positionTop = listRow.offset()?.top
    let positionLeft = listRow.offset()?.left
    let height = listRow.outerHeight()
    let width = listRow.outerWidth()
    let menu = listRow.find('.menu')
    menu.css("top", positionTop-$(window).scrollTop()+height+'px')
    if (listRow.hasClass('right')){
        menu.css("left", positionLeft+(width - menu.outerWidth())+'px')
    }
    else if (listRow.hasClass('left')){
        menu.css("left", positionLeft+'px')
    }
}
