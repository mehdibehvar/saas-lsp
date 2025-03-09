/* eslint-disable max-lines-per-function */

import axios from 'axios';
import { toastErrorMessages } from '../../app/utilities/v3-errorHandler';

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

      // Get the initial transform values from the element's computed style
      const initialTransform = window.getComputedStyle(target).transform;
      const initialMatrix = new DOMMatrix(initialTransform);
      const initialX = initialMatrix.m41;
      const initialY = initialMatrix.m42;

      // Get the stored drag offset or initialize it
      const x = (parseFloat($(target).attr('data-x')) || initialX) + event.dx;
      const y = (parseFloat($(target).attr('data-y')) || initialY) + event.dy;

      // Apply the transform
      $(target).css('transform', `translate(${x}px, ${y}px)`);

      // Store the current position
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
        ).css(
            'width',
            '100%'
        ).css(
            'height',
            event.detail.media.dimension.height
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
            if (origEl.id) {
              const cloneEl = $(clone).find(`#${origEl.id}`)[0];

              // Remove the transform related attributes
              $(cloneEl).removeAttr('data-x');
              $(cloneEl).removeAttr('data-y');
            }
          });

        const templateName = $('#templateName').val();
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
      listeners: {
        move: dragMoveListener,
        // Add start listener to initialize the position
        start: (event) => {
          const target = event.target;
          const transform = window.getComputedStyle(target).transform;
          const matrix = new DOMMatrix(transform);

          // Store initial position if not already stored
          if (!$(target).attr('data-x')) {
            $(target).attr('data-x', matrix.m41);
            $(target).attr('data-y', matrix.m42);
          }
        },
      },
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
          },
        })
        .then(() => {
          if (method === 'post') {
            window.location.href = redirect;
            return;
          }
          window.location.reload();
        })
        .catch((error) => {
          toastErrorMessages(error.response.data);
        });
    };

    handleFontControls();
    handleBackgroundUpload();
    handleSave();
    handleDocumentClick();
  });
};
