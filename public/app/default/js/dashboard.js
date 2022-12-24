$('.sidebar-toggle').click(function (){
   $('body').toggleClass('sidebar-expanded');
});

const navbar_search = $('.navbar-search');
const navbar_search_input = $('.navbar-search input');
$(navbar_search_input).focus(function (){
   navbar_search.addClass('focus');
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
let i = 1;
$('.like-btn').click(function (){
    let countNum = $(this).find('.count');
    let bubble = $(this).find('.bubble');

    countNum.addClass("count-motion");
    bubble.addClass("bubble-motion");
    i++;
    countNum.text(i);
    setTimeout(() => {
        countNum.removeClass("count-motion");
        bubble.removeClass("bubble-motion");
    }, 800);
});
