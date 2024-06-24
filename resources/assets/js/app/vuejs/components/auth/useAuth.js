export const lspDomain = window.location.hostname;
export const lspOrigin = window.location.origin;

const appUrl=process.env.APP_URL?process.env.APP_URL:lspOrigin;
const apiBaseUrl=process.env.API_BASE_URL?process.env.API_BASE_URL:`${appUrl}/api`;
const clientUrl=process.env.CLIENT_URL?process.env.CLIENT_URL:lspOrigin;

export const URLS={
    CLIENT_URL:clientUrl,
    API_BASE_URL:apiBaseUrl,
    APP_URL:appUrl,
}

export const expireDays = (expireAt) => {
    const currentDate = new Date();
    const expirationDate = new Date(expireAt);
    const timeDifference = expirationDate - currentDate;
    const expiresInDays = timeDifference / (1000 * 60 * 60 * 24);
    return expiresInDays;
};