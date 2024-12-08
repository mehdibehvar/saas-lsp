import mobileNormalizer from "./mobile-normalizer";

document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[name=s]');

    inputs.forEach(function (input) {
        input.addEventListener('input', function(e) {
            e.target.value = mobileNormalizer(e.target.value)
        });
    })
});
