$(document).ready(function () {
    $('textarea.pretty-json').each(function (index, element) {
        let ugly = element.value,
            obj = JSON.parse(ugly);
        element.value = JSON.stringify(obj, undefined, 4);
    })
})
