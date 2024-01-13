// Tabs Component
$(function() {
    $(document).on('click', '[data-jsc=tabs] .item', function (e) {
        e.preventDefault();

        let parent = $(this).closest("[data-jsc=tabs]");
        $(this).parent().find('> .item').removeClass('active');
        $(this).addClass('active');
        parent.find("> .tab-content").removeClass('active');
        parent.find("> .tab-content:eq(" + $(this).index() + ")").addClass('active');
    });
});