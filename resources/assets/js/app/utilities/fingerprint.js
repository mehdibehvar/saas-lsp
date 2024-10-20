import FingerprintJS from "@fingerprintjs/fingerprintjs";

const setFingerprint = function () {
    const fpPromise = FingerprintJS.load();
    fpPromise
        .then(fp => fp.get())
        .then(result => {
            $('input[type=hidden][name=fingerprint]').val(result.visitorId);
        })
        .catch(error => {
            console.error('Error in fingerprinting:', error);
        });
};

const getFingerprint = async function () {
    try {
        const fp = await FingerprintJS.load();
        const result = await fp.get();
        const fingerPrint = result.visitorId;
        return fingerPrint;
    } catch (error) {
        console.error('Error in fingerprinting:', error);
    }
};

export default {
    setFingerprint,
    getFingerprint
};
