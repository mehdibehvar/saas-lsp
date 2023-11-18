function generateRandomString(length, justLowerCase = false) {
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

function generateRandomNumber(min, max) { // min and max included
    return Math.floor(Math.random() * (max - min + 1) + min)
}