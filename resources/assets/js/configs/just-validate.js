import JustValidate from 'just-validate';

$(function () {
    let fileForm = $('#file-manager-form')[0];
    if (fileForm.getAttribute('data-jsc') !== 'ajax-form') {

        const FileManagerValidation = new JustValidate('#file-manager-form');

        if (fileForm.elements['title']) {
            FileManagerValidation
                .addField('input[name=title]', [
                    {
                        rule: 'required',
                        errorMessage: 'نام پرسونا را وارد کنید.',
                    },
                    {
                        rule: 'maxLength',
                        value: 250,
                        errorMessage: 'نام بسیار طولانی است.',
                    },
                ])
        }

        if (fileForm.elements['file']) {
            FileManagerValidation
                .addField('input[name=file]', [
                    {
                        rule: 'files',
                        value: {
                            files: {
                                types: [
                                    'image/jpeg',
                                    'image/svg+xml',
                                    'image/png',
                                    'image/webp',
                                    'image/gif',
                                    'application/pdf',
                                    'application/epub+zip',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'application/msword',
                                    'application/vnd.ms-powerpoint',
                                    'application/vnd.ms-excel',
                                    'application/msexcel',
                                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                    'text/csv',
                                    'application/octet-stream',
                                    'application/zip',
                                    'video/mp4'
                                ],
                            },
                        },
                        errorMessage: 'فرمت فایل معتبر نمی باشد.',
                    },
                    {
                        rule: 'files',
                        value: {
                            files: {
                                // Bytes => 1000B == 1KB
                                maxSize: (1048576) * 30, //30MB
                            },
                        },
                        errorMessage: 'اندازه فایل حداکثر می توانید ۳۰ مگابایت باشد.',
                    },
                ])
        }
    }

    let forms = $('form[data-jsc=ajax-form]');

    forms.each(function (index, form) {
        let validation = new JustValidate(form);

        if (form.elements['title']) {
            validation = validation.addField('input[name=title]', [
                {
                    rule: 'required',
                    errorMessage: 'نام پرسونا را وارد کنید.',
                },
                {
                    rule: 'maxLength',
                    value: 250,
                    errorMessage: 'نام بسیار طولانی است.',
                },
            ]);
        }

        if (form.elements['file']) {
            validation = validation.addField('input[name=file]', [
                {
                    rule: 'required',
                    errorMessage: 'test',
                },
                {
                    rule: 'files',
                    value: {
                        files: {
                            types: [
                                'image/jpeg',
                                'image/svg+xml',
                                'image/png',
                                'image/webp',
                                'image/gif',
                                'application/pdf',
                                'application/epub+zip',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.ms-excel',
                                'application/msexcel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'text/csv',
                                'application/octet-stream',
                                'application/zip',
                                'video/mp4'
                            ],
                        },
                    },
                    errorMessage: 'فرمت فایل معتبر نمی باشد.',
                },
                {
                    rule: 'files',
                    value: {
                        files: {
                            // Bytes => 1000B == 1KB
                            maxSize: (1048576) * 30, //30MB
                        },
                    },
                    errorMessage: 'اندازه فایل حداکثر می توانید ۳۰ مگابایت باشد.',
                },
            ]);
        }
    });

})

