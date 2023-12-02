$(function () {
    const hrPositionUrl=JSON.parse($('#dashboard-manager-form').data('json'));
   
        $('#allowed_roles').select2({
            ajax: {
                url:hrPositionUrl ,
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.name_en,
                            text: item.name_fa,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        $('#allowed_users').select2({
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
                            text: item.display_name + ' - ' + item.email,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

})