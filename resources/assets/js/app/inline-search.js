// inpage search script
$(function() {
    $(document).on('keyup', '#inpagesearch', function (e) {
        // inpage search script
        keyword = $(this).val().toLowerCase();
        $(".srbox, .srtext").removeClass("srmatch srhide");
        $(".srcontext .srmsg").remove();
        if (keyword.length == 0) {
            return false;
        }

        var matches = 0;
        $(".srtext").each(function (i, tag) {
            box = $(this).closest(".srbox");
            if ($(this).html().toLowerCase().includes(keyword)) {
                $(this).removeClass("srhide");
                box.addClass("srmatch").removeClass("srhide");
                matches++;
            } else {
                $(this).addClass("srhide");
                if (!box.is('.srmatch'))
                    box.addClass("srhide");
            }
        });

        matches = toFaNumber(matches);
        if ($(".srcontext").hasClass('msginputgroup')) {
            $("<div class='srmsg max-w-fit d-flex align-items-center ps-xxs'>" +
                "<span class='badge bg-primary-20 text-secondary h-fit py-1 px-xxs t-small fs-13'>" + matches + " نتیجه</span>" +
                "</div>").appendTo(".srmsgparent");
        } else {
            if (matches == 0) {
                $("<p class='srmsg t-title text-secondary-60 text-end'>نتیجه ای برای این جستجو یافت نشد</p>").prependTo(".srcontext");
            } else {
                $("<p class='srmsg t-title text-secondary-60 text-end'>" + matches + " نتیجه یافت شد.</p>").prependTo(".srcontext");
            }
        }
    });

    // Out of Standard
    $(document).on('click', '.search-box .search-btn', function (e) {
        let _this = $(this);

        if (window.outerWidth <= 991.98 && !_this.closest('.search-box').hasClass('active')) {
            e.preventDefault();
            _this.closest('.search-box').addClass('active');
            _this.closest('.search-box').find('input').focus();
        }
    });

    $(document).on('click', '.search-box .close-btn', function () {
        $(this).closest('.search-box').removeClass('active');
    });
});