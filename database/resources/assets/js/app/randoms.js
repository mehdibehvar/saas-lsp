export function generateRandomString(length, justLowerCase = false) {
    let result = '';
    let characters;
    if (justLowerCase == true) {
        characters = 'abcdefghijklmnopqrstuvwxyz';
    } else {
        characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    }
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
        counter += 1;
    }
    return result;
}

export function generateRandomNumber(min, max) { // min and max included
    return Math.floor(Math.random() * (max - min + 1) + min)
}

export const generateCouponCode = (name) => {
    let map = {
            'ا': 'a',
            'آ': 'a',
            'ب': 'b',
            'پ': 'p',
            'ت': 't',
            'ث': 's',
            'ج': 'j',
            'چ': 'ch',
            'ح': 'h',
            'خ': 'kh',
            'د': 'd',
            'ذ': 'z',
            'ر': 'r',
            'ز': 'z',
            'ژ': 'zh',
            'س': 's',
            'ش': 'sh',
            'ص': 's',
            'ض': 'z',
            'ط': 't',
            'ظ': 'z',
            'ع': 'a',
            'غ': 'gh',
            'ف': 'f',
            'ق': 'gh',
            'ک': 'k',
            'گ': 'g',
            'ل': 'l',
            'م': 'm',
            'ن': 'n',
            'و': 'v',
            'ه': 'h',
            'ی': 'i',
            'ي': 'i',
        },
        i = 0,
        fName = '';

    // dash, underline, space, half space, ـ
    name = name.split(/[-_ ‌,ـ]/)[0]
    // name = name.replace(' ', '')
    for (i; i < name.length; i++) {
        if (i !== 0 && name[i] === 'و') {
            fName += 'o';
            continue;
        }

        if (name[i] !== undefined) {
            if (map[name[i]] === undefined) {
                fName += name[i];
                continue;
            }
            fName += map[name[i]];
        }
    }

    return fName + generateRandomNumber(10, 99) + generateRandomString(4, true);
};
