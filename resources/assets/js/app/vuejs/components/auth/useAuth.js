export const lspDomain = window.location.hostname;
export const lspOrigin = window.location.origin;

export const expireDays = (expireAt) => {
    const currentDate = new Date();
    const expirationDate = new Date(expireAt);
    const timeDifference = expirationDate - currentDate;
    const expiresInDays = timeDifference / (1000 * 60 * 60 * 24);
    return expiresInDays;
};
