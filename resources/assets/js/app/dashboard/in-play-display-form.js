export const initInPlayDisplayForm = () => {
  const inPlayDisplayForms = document.querySelectorAll('.in-play-display-form');
if (inPlayDisplayForms.length === 0) {
    return;
}
  inPlayDisplayForms.forEach(function (displayElement) {
    const inPlayDisplayFormVideo = displayElement.querySelector('video');
    const inPlayDisplayFormTimeDisplayResult =
      displayElement.querySelector('.time');
    const inPlayDisplayFormSecondDisplayResult =
      displayElement.querySelector('.second');
    const inPlayDisplayFormSwitchElement =
      displayElement.querySelector('.switch');
    const inPlayDisplayFormBadgeElement =
      displayElement.querySelector('.badge');
    const modalElement = displayElement.closest('.modal');
    const closeButton = modalElement
      ? modalElement.querySelector('.close')
      : null;

    if (
      !inPlayDisplayFormVideo ||
      !inPlayDisplayFormTimeDisplayResult ||
      !inPlayDisplayFormSecondDisplayResult ||
      !inPlayDisplayFormSwitchElement ||
      !displayElement ||
      !inPlayDisplayFormBadgeElement
    ) {
      console.error('Some elements are missing');
      return;
    }

    function formatTime(seconds) {
      const h = Math.floor(seconds / 3600)
        .toString()
        .padStart(2, '0');
      const m = Math.floor((seconds % 3600) / 60)
        .toString()
        .padStart(2, '0');
      const s = Math.floor(seconds % 60)
        .toString()
        .padStart(2, '0');
      return h > 0 ? `${h}:${m}:${s}` : `${m}:${s}`;
    }

    inPlayDisplayFormVideo.addEventListener('loadedmetadata', function () {
      const startTime = this.getAttribute('data-start-time');
      if (startTime) {
        this.currentTime = parseFloat(startTime);
      }
    });

    inPlayDisplayFormVideo.addEventListener('timeupdate', function () {
      const currentTime = inPlayDisplayFormVideo.currentTime;
      inPlayDisplayFormTimeDisplayResult.textContent = formatTime(currentTime);
      inPlayDisplayFormSecondDisplayResult.value = Math.floor(currentTime);
    });

    inPlayDisplayFormSwitchElement.addEventListener('change', function () {
      const isChecked = inPlayDisplayFormSwitchElement.checked;
      inPlayDisplayUpdate(isChecked);
    });

    // Initial state: disable video controls
    inPlayDisplayUpdate(inPlayDisplayFormSwitchElement.checked);

    // Check if the video is playing when trying to close the modal
    if (closeButton) {
      closeButton.addEventListener('click', function (event) {
        if (!inPlayDisplayFormVideo.paused) {
          event.stopPropagation();
          toast(
            'ابتدا پخش ویدیو را متوقف یا نمایش در حین پخش را غیرفعال کنید',
            'danger',
          );
        }
      });
    }

    // Check if the modal is being hidden
    if (modalElement) {
      const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
          if (
            mutation.attributeName === 'style' &&
            modalElement.style.display === 'none'
          ) {
            if (!inPlayDisplayFormVideo.paused) {
              modalElement.style.display = 'block'; // Prevent hiding the modal
              toast('با موفقیت انجام شد', 'success');
            }
          }
        });
      });

      observer.observe(modalElement, { attributes: true });
    }

    function inPlayDisplayUpdate(isChecked) {
      displayElement.classList.toggle('primary', isChecked);
      displayElement.classList.toggle('secondary', !isChecked);
      inPlayDisplayFormBadgeElement.classList.toggle(
        'badge-primary',
        isChecked,
      );
      inPlayDisplayFormBadgeElement.classList.toggle(
        'badge-secondary-light',
        !isChecked,
      );

      if (isChecked) {
        inPlayDisplayFormVideo.controls = true;
      } else {
        inPlayDisplayFormVideo.controls = false;
        inPlayDisplayFormVideo.pause();
      }
    }
  });
};

export const initFormCheckBox = () => {
  const onchangeFormCheckBox = $('[data-jsc=ajax-form-onChange]').find(
    'input[type="checkbox"]',
  );
  if (onchangeFormCheckBox.length === 0) {
    return;
  }
  onchangeFormCheckBox.on('change', function () {
    const hiddenInputVal = this.checked == true ? 1 : 0;        
    $(this)
      .prev('input[type="hidden"]:not([name="_token"]')
      .val(hiddenInputVal);
  });
};