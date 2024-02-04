$(function () {
    let currentStatusInput = $('input[type=radio][name=current_status_id]');
    currentStatusInput.each(function () {
        let currentStatusId = $(this).data('current_status_id');
        let statusLogs = $(this).data('status_logs');
        let orderId = $(this).data('order_id');
        let orderComment = $('#order_comment_' + orderId);
        let index = statusLogs?.findIndex(log => log.id == currentStatusId);
        if (index > -1) {
            orderComment.val(statusLogs[index]?.comment);
        }
    });
    currentStatusInput.change(function () {
        let statusLogs = $(this).data('status_logs');
        let id = $(this).val();
        let str = $(this).data('default_comment_' + id);
        let orderId = $(this).data('order_id');
        let orderComment = $('#order_comment_' + orderId);
        let index = statusLogs?.findIndex(log => log.id == id);
        if (index > -1) {
            let comment = statusLogs[index]?.comment;
            if (comment.length > 0) {
                orderComment.val(comment);
            }
        } else {
            str = str.replace('#order.hashid#', $(this).data('order_code'));
            str = str.replace('#order.username#', $(this).data('username'));
            str = str.replace('#order.pay_amount#', $(this).data('pay_amount') + ' تومان');
            str = str.replace('#order.date#', $(this).data('date'));
            orderComment.val(str);
        }

    });
});
