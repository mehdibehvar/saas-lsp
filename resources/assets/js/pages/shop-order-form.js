$(function () {
    /**
     * In script set data for order status
     * 1. Set Default Comment (initialize comment)
     * 2. Change Status of Order and Update Comment
     * @type {*|jQuery|HTMLElement}
     */
    let currentStatusInput = $('input[type=radio][name=current_status_id]');
    // Set Default Comment
    currentStatusInput.each(function () {
        let currentStatusId = $(this).data('current_status_id');
        let statusLogs = $(this).data('status_logs');
        let orderId = $(this).data('order_id');
        let orderComment = $('#order_comment_' + orderId);
        let index = statusLogs?.findIndex(log => log.current_status_id == currentStatusId);
        // check is exists comment in previous status logs and set in order comment
        if (index > -1) {
            orderComment.val(statusLogs[index]?.comment);
        } else {
            // find default comment in statuses and replace text and set in order comment
            let id = $(this).val();
            let str = $(this).data('default_comment_' + id);
            if (str.length > 0 && currentStatusId == id) {
                orderComment.val(replaceOrderText(str, this));
            }
        }
    });
    // Change Status of Order and Update Comment
    currentStatusInput.change(function () {
        let statusLogs = $(this).data('status_logs');
        let id = $(this).val();
        let str = $(this).data('default_comment_' + id);
        let orderId = $(this).data('order_id');
        let orderComment = $('#order_comment_' + orderId);
        let index = statusLogs?.findIndex(log => log.current_status_id == id);
        if (index > -1) {
            let comment = statusLogs[index]?.comment;
            if (comment.length > 0) {
                orderComment.val(comment);
            }
        } else {
            orderComment.val(replaceOrderText(str, this));
        }

    });

    // replace variables in order text
    function replaceOrderText(str, item)
    {
        str = str.replace('#order.hashid#', $(item).data('order_code'));
        str = str.replace('#order.username#', $(item).data('username'));
        str = str.replace('#order.pay_amount#', $(item).data('pay_amount') + ' تومان');
        str = str.replace('#order.date#', $(item).data('date'));
        return str;
    }
});
