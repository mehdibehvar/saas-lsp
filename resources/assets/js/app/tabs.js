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

    $(document).on('click', '[data-target_tab]', function () {
        let _this = $(this),
            targetTab = _this.data('target_tab'),
            parent = _this.closest("[data-jsc=tabs]")

        parent.find('.header > .item').removeClass('active');
        parent.find('.header > .item' + targetTab).addClass('active');

        parent.find("> .tab-content").removeClass('active');
        parent.find('.tab-content' + targetTab).addClass('active');
    });
});
