
$(function () {
    // console.log("js-pages-select2-scripts");
    let usersUrl=JSON.parse(document.getElementById('bpms-users-select2').dataset.json);
    $('select.crm-user').select2({
        ajax: {
            url: usersUrl,
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.id,
                        text: item.display_name,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });
  /////select2-owners
    let ownersUrl=JSON.parse(document.getElementById('bpms-owners-select2').dataset.json);
    $('select.owner').select2({
        selectionCssClass: "sm b-0",
        ajax: {
            url: ownersUrl,
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.id,
                        text: item.display_name,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });
//////related_to
let AvailableForPurchaseUrl = JSON.parse($('.related_to').data('json'));

    $('.related_to').select2({
        placeholder: 'انتخاب محصول',
        selectionCssClass: "sm",
        ajax: {
            url: AvailableForPurchaseUrl,
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.table + '-' + item.id,
                        text: item.table_fa + ' > ' + item.title,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });


})