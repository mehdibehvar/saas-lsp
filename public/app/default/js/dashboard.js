$('.sidebar-toggle').click(function (){
   $('body').toggleClass('sidebar-expanded');
});

const navbar_search = $('.navbar-search');
const navbar_search_input = $('.navbar-search input');
$(navbar_search_input).focus(function (){
   navbar_search.addClass('focus');
});

// Request ajax without form
$(document).on('click', '[data-jsc=ajax-request]', function (e) {
    e.preventDefault();

    const tag = $(this),
        data = JSON.parse(tag.attr('data-ajax')),
        target = $(tag).closest(data.selector),
        route = data.route,
        method = data.method ?? 'post';

    if (data.confirm === 1) {
        if (!confirm('آیا از انجام این مورد مطمئن هستید؟')) {
            return false;
        }
    }

    if (data.action === 'replace') {
        if (target.length === 0) {
            alert('سلکتور تنظیم شده ' + data.selector + ' صحیح نمی باشد.')
            return false
        }
        target.css('opacity', 0.5)
    } else {
        // alert('در حال ارسال ...')
        tag.css('opacity', 0.5)
    }

    $.ajax({
        url: route,
        data: data,
        method: method,
        success: function (response) {
            if (data.action === 'replace') {
                target.css('opacity', 1).html(response);
                return;
            }
            alert(response.message)
            if (data.action === 'refresh' && response.success) {
                setTimeout(function () {
                    location.reload()
                }, 700)
            }
            tag.css('opacity', 1)
        },
        error: function (response) {
            target.css('opacity', 1);
            tag.css('opacity', 1);
            if (data.action == 'replace') {
                alert('خطایی در دریافت و رندر اطلاعات رخ داده است');
                return;
            }
            alert(response.responseJSON.message);
        }
    })
});

$('.dropdown').click(function (){
   $(this).toggleClass('show');
});

$('.accordions .accordion .label').click(function (){
   $(this).closest('.accordion').toggleClass('expanded');
   $('.accordions .accordion').not($(this).closest('.accordion')).removeClass('expanded');
});
$('.search-box .search-btn').click(function (){
   $(this).closest('.search-box').addClass('active');
   $(this).closest('.search-box').find('input').focus();
});
$('.search-box .close-btn').click(function (){
   $(this).closest('.search-box').removeClass('active');
});
$('.filter-btn').click(function (){
   $('.filter-content').toggleClass('d-none');
});
$('.drawer-section-btn').click(function (){
   $('.drawer-section').toggleClass('active');
});

$('.input input,.input textarea').focus(function (){
   $(this).closest('.input').addClass('focus');
}).focusout(function (){
   if ($(this).val() == '') {
      $(this).closest('.input').removeClass('focus');
      $(this).closest('.input').removeClass('not_empty');
   }
});
$(document).ready(function(){
   $('.input input,.input textarea').each(function() {
      if ($(this).val() != '') {
         $(this).closest('.input').addClass('not_empty');
      }
   });

});

$('.collapse-btn').click(function (){
    $(this).closest('.collapse').toggleClass('collapsed');
});


//Like Button
$('.like-btn').click(function (){
    let likeCounter = $(this).find('.count');
    let likeCount = likeCounter.data('count');
    let message = $(this).find('.message');
    let bubble = $(this).find('.bubble');

    message.addClass("message-motion");
    bubble.addClass("bubble-motion");
    likeCount++;
    likeCounter.data('count', likeCount);
    likeCounter.text(likeCount);
    setTimeout(() => {
        message.removeClass("message-motion");
        bubble.removeClass("bubble-motion");
    }, 800);
});
