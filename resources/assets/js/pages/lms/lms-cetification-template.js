/* eslint-disable max-lines-per-function */

export const initCertificationTemplate = () => {
  if ($('.fn-certification-template').length === 0) return;
  $(function () {
    let activeElement = null;
    const certificateObjElement = $('#certificate');
    const formTemplate = $('.fn-certification-template');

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
    const handleStartUploadingFileAndShowSpinner = () => {
      $(window).on('startupload', function (event) {
        if (event.detail.isStart) {
          certificateObjElement.css('backgroundImage', 'none');
          certificateObjElement.addClass('spinner-center xxxl secondary');
        }
      });
    };
    const handleEndUploadingFileAndRemoveSpinner = () => {
      $(window).on('endupload', function (event) {
        if (event.detail.isEnd) {
          certificateObjElement.removeClass('spinner-center xxxl secondary');
        }
      });
    };
    const handleBackgroundUpload = () => {
      $(window).on('uploaded', function (event) {
        certificateObjElement
          .css('backgroundImage', `url(${event.detail.media.url})`)
          .css('width', '100%')
          .css('height', event.detail.media.dimension.height);
      });
    };

    const handleSave = () => {
      $(document).on('click', '#saveBtn', function () {
        const certificateElement = certificateObjElement[0];
        const clone = $(certificateElement).clone(true)[0];
        formTemplate.find('input[name="content"]').val(clone.outerHTML);

        $(certificateElement)
          .find('.draggable')
          .each(function (_, origEl) {
            if (origEl.id) {
              const cloneEl = $(clone).find(`#${origEl.id}`)[0];

              // Remove the transform related attributes
              $(cloneEl).removeAttr('data-x');
              $(cloneEl).removeAttr('data-y');
            }
          });
      });
    };

    // this is for clicking on the outside of the draggable element and deselecting the active element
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

    // Initialize draggable functionality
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

    handleFontControls();
    handleBackgroundUpload();
    handleSave();
    handleDocumentClick();
    handleStartUploadingFileAndShowSpinner();
    handleEndUploadingFileAndRemoveSpinner();
  });
};
