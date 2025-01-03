import mobileNormalizer from "./mobile-normalizer";

export const initMobileNormalizer = () => {
    const inputs = document.querySelectorAll('input[name=s]');
    if (inputs.length === 0) {
        return;
    }
    inputs.forEach(function (input) {
        input.addEventListener('input', function(e) {                        
            e.target.value = mobileNormalizer(e.target.value)
        });
    })
};

$(function () { 
    initMobileNormalizer();
});