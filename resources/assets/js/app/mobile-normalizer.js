export default function mobileNormalizer(value) {
    // Regex pattern to find Iranian mobile numbers with +98 or 0 prefix
    const phoneWithPrefixRegex = /(?:\+98|0)?(?:[\s\-_.]*9\d{2}[\s\-_.]*\d{3}[\s\-_.]*\d{4})\b/g;

    // Regex pattern to find any 10 digits in a row with allowed separators
    const tenDigitsRegex = /(?:[\s\-_.]*\d){10}/g;

    // Replace mobile numbers with prefixes
    value = value.replace(phoneWithPrefixRegex, function(match) {
        // Remove all non-numeric characters
        let digits = match.replace(/\D/g, '');

        // Remove '98' or '0' prefix if present
        if (digits.startsWith('98')) {
            digits = digits.slice(2);
        } else if (digits.startsWith('0')) {
            digits = digits.slice(1);
        }

        // Ensure the number is exactly 10 digits
        if (digits.length === 10) {
            return digits;
        } else {
            // If the number is incomplete, leave it unchanged
            return match;
        }
    });

    // Replace any 10-digit sequences with allowed separators
    value = value.replace(tenDigitsRegex, function(match) {
        // Remove all non-numeric characters
        let digits = match.replace(/\D/g, '');

        // Ensure the number is exactly 10 digits
        if (digits.length === 10) {
            return digits;
        } else {
            // If the number is incomplete, leave it unchanged
            return match;
        }
    });

    // Update the input field with the standardized value
    return value;
}
