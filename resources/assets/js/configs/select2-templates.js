let templates = [];

templates['default'] = {
    selection: undefined,
    template: undefined,
    getResults: function (data) {
        return {
            results: data.map(item => {
                return {
                    id: item.key,
                    text: item.value,
                };
            }),
        };
    },
};

templates['products'] = {
    selection: undefined,
    template: undefined,
    getResults: function (data) {
        return {
            results: data.map(item => {
                return {
                    id: item.table + ',' + item.id,
                    text: item.table_fa + ' > ' + item.title,
                };
            }),
        };
    },
};

templates['users'] = {
    selection: function (data) {
        if (data.text) {
            return data.text;
        }

        if (data.displayName == undefined) {
            return '';
        }

        let avatar = data.avatarUrl != undefined ? '<img class="avatar" src="' + data.avatarUrl + '" /> ' : '';
        return '<span class="select2-custom-option">' + avatar + data.displayName + '</span>';
    },
    template: function (data) {
        let avatar = data.avatarUrl != undefined ? '<img class="avatar" src="' + data.avatarUrl + '" /> ' : '';

        return '<span class="select2-custom-option">' + avatar + data.displayName + '</span>' +
            '<span class="pt-2 d-block t-subtitle ltr select2-custom-option">' +
            '<i class="si-email-r icon-fix"></i> ' + data.email + '</span>' +
            '<span class="t-subtitle d-block ltr select2-custom-option">' +
            '<i class="si-smartphone-r icon-fix"></i> ' + data.mobile + '</span>';
    },
    getResults: function (data) {
        return {
            results: data.map(item => {
                return {
                    id: item.id,
                    // text: item.display_name + ' - ' + item.mobile + ' - ' + item.email,
                    avatarUrl: item.avatar_url,
                    displayName: item.display_name,
                    mobile: item.mobile,
                    email: item.email,
                };
            }),
        };
    },
};

templates['simple-users'] = {
    selection: templates['users']['selection'],
    template: function (data) {
        let avatar = data.avatarUrl != undefined ? '<img class="avatar" src="' + data.avatarUrl + '" /> ' : '';

        return '<div class="select2-custom-option">' + avatar + data.displayName + '</div>';
    },
    getResults: templates['users']['getResults'],
};
templates['categories'] = {
    selection: undefined,
    template: undefined,
    getResults: function (data) {
        if (data.length == 0) {
            var startButton = document.getElementById("start");
            $("#create-category").css('display','inline-flex');
            startButton.style.display = 'none';
        }
        return {
            results: data.map(item => {
                return {
                    id: item.id,
                    text: item.id + ' > ' + item.name_fa,
                };
            }),
        };
    },
};
export default templates;
