document.addEventListener('chosen-option', function (event) {
    const selectElement = event.target;

    if (!(selectElement instanceof Element)) {
        console.error('event.target یک عنصر DOM نیست:', selectElement);
        return;
    }

    const parentForm = selectElement.closest('form');
    if (parentForm) {
        const durationInput = parentForm.querySelector('input[name="duration_hours"]');
        if (durationInput) {
            durationInput.value = event.detail.durationHours;
        }
    }
});