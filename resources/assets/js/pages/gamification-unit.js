$(function () {
    const hrPositionUrl=JSON.parse($('#gamif-unit-form').data('json'));
    $(function () {
        $('.access_for').select2({
            ajax: {
                url: hrPositionUrl,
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
    });
})