$(function () {
    const allowedCharacters = /^[a-zA-Z0-9\s\-]*$/;

    // Add event listener to inputs with .english-only class
    document.addEventListener('input', function (e) {
        if (e.target.matches('.english-only')) {
            const value = e.target.value;
            // Remove any disallowed characters
            if (!allowedCharacters.test(value)) {
                e.target.value = value.replace(/[^a-zA-Z0-9\s\-]/g, '');
            }
        }
    });
});
