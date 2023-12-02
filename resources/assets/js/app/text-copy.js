$(function() {
    // Copy text
    $(document).on('click', '[data-jsc=copy]', function (e) {
        e.stopPropagation();
        e.preventDefault();
        try {
            let _this = $(this),
                value = _this.attr('data-value'),
                tempInput = document.createElement("input");

            tempInput.value = value;
            document.body.append(tempInput);
            tempInput.select();
            document.execCommand("copy");
            tempInput.remove();
            _this.addClass("text-success");
            setTimeout(function () {
                _this.removeClass("text-success");
            }, 1000)
        } catch (e) {
            console.log(e)
        }
    });
});