$(document).ready(function () {
    $('#users_list').select2({
        ajax: {
            url: '/api/v1/users',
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
                        text: item.real_name + " - " + item.email,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });
});
