/* eslint-disable max-lines-per-function */

import axios from "axios";
import {route} from "ziggy-js";
import {toastErrorMessages} from "../../app/utilities/v3-errorHandler";

export const initCertificationTemplate = () => {
    if ($('.fn-certification-template').length === 0) return;
    $(function () {
        let activeElement = null;
        const url = $('#header').data('url');
        const method = $('#header').data('method');
        const redirect = $('#header').data('redirect');

        // Drag functionality handler
        const dragMoveListener = (event) => {
            const target = event.target;
            const x = (parseFloat($(target).attr('data-x')) || 0) + event.dx;
            const y = (parseFloat($(target).attr('data-y')) || 0) + event.dy;

            $(target).css('transform', `translate(${x}px, ${y}px)`);
            $(target).attr('data-x', x);
            $(target).attr('data-y', y);
        };

        // Font size control handlers
        const handleFontControls = () => {
            $(document).on('click', '.draggable', function (e) {
                $('.draggable').removeClass('active');
                activeElement = this;
                $(this).addClass('active');
                const currentSize = $(this).css('fontSize');
                $('#fontSizeInput').val(parseInt(currentSize));
                e.stopPropagation();
            });

            $(document).on('input', '#fontSizeInput', function () {
                if (activeElement) {
                    $(activeElement).css('fontSize', `${$(this).val()}px`);
                }
            });
        };

        // Background upload handlers
        const handleBackgroundUpload = () => {
            $(window).on('uploaded', function (event) {
                $('#certificate').css(
                    'backgroundImage',
                    `url(${event.detail.media.url})`,
                );
            });

            $(document).on('click', '#uploadBtn', function () {
                $('#bgInput').click();
            });

            $(document).on('change', '#bgInput', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#certificate').css('backgroundImage', `url(${e.target.result})`);
                    };
                    reader.readAsDataURL(file);
                }
            });
        };

        // Save functionality
        const handleSave = () => {
            $(document).on('click', '#saveBtn', function () {
                const certificate = $('#certificate')[0];
                const clone = $(certificate).clone(true)[0];

                $(certificate)
                    .find('.draggable')
                    .each(function (index, origEl) {
                        const origRect = origEl.getBoundingClientRect();
                        const containerRect = certificate.getBoundingClientRect();
                        const effectiveLeft = origRect.left - containerRect.left;
                        const effectiveTop = origRect.top - containerRect.top;

                        if (origEl.id) {
                            const cloneEl = $(clone).find(`#${origEl.id}`)[0];
                            $(cloneEl).css('transform', '');
                            $(cloneEl).removeAttr('data-x');
                            $(cloneEl).removeAttr('data-y');
                            $(cloneEl).css({
                                left: `${effectiveLeft}px`,
                                top: `${effectiveTop}px`,
                            });
                        }
                    });

                const templateName = $('#templateName').val();
                const backgroundImage =
                    $('#certificate').css('backgroundImage') ||
                    "url('https://slidemodel.com/wp-content/uploads/FF0417-01-free-certificate-template-16x9-1.jpg')";

        //         const fullHTML = `
        //   <!DOCTYPE html>
        //   <html lang="fa">
        //   <head>
        //     <meta charset="UTF-8">
        //     <title>مدرک ذخیره شده</title>
        //      <link rel="stylesheet" href="https://cdn.planet.bz/font/iranyekan/font.css" />
        //     <style>
        //       body {
        //         margin: 0;
        //         padding: 0;
        //         font-family: 'IRANYekan', Tahoma, sans-serif;
        //         direction: rtl;
        //         background-color: #f0f0f0;
        //
        //       }
        //       #certificate {
        //         width: 1600px;
        //         height: 900px;
        //         position: relative;
        //         margin: 20px auto;
        //         border: 1px solid #ccc;
        //         background-image: ${backgroundImage};
        //         background-size: cover;
        //         background-position: center;
        //       }
        //       .draggable {
        //         position: absolute;
        //         padding: 10px;
        //         background: rgba(255, 255, 255, 0.7);
        //         border: 1px solid #333;
        //         user-select: none;
        //       }
        //     </style>
        //   </head>
        //   <body>
        //     ${clone.outerHTML}
        //   </body>
        //   </html>
        // `;

                const uniqueId = $('input[name="unique_id"]').val();

                storeTemplate(templateName, clone.outerHTML, uniqueId);
            });
        };

        // Document click handler
        const handleDocumentClick = () => {
            $(document).on('click', function (e) {
                if (
                    $(e.target).closest('.draggable').length === 0 &&
                    !e.target.closest('#fontControls')
                ) {
                    $('.draggable').removeClass('active');
                    activeElement = null;
                }
            });
        };

        // Initialize everything
        interact('.draggable').draggable({
            modifiers: [
                interact.modifiers.restrictRect({
                    restriction: 'parent',
                    endOnly: true,
                }),
            ],
            inertia: true,
            autoScroll: true,
            listeners: {move: dragMoveListener},
        });

        const storeTemplate = (title, content, uniqueId) => {
            axios
                .request({
                    method: method,
                    url: url,
                    data: {
                        title: title,
                        content: content,
                        unique_id: uniqueId,
                    }
                })
                .then((res) => {
                    if (method === 'post') {
                        window.location.href = redirect
                        return;
                    }
                    window.location.reload()
                })
                .catch((error) => {
                    toastErrorMessages(error.response.data)
                });
        };

        handleFontControls();
        handleBackgroundUpload();
        handleSave();
        handleDocumentClick();
    });
};
