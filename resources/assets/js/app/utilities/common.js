import Cookies from "js-cookie";

export const formatSizeUnits = (bytes) => {
    if (bytes >= 1073741824) {
        bytes = (bytes / 1073741824).toFixed(2) + " گیگابایت";
    } else if (bytes >= 1048576) {
        bytes = (bytes / 1048576).toFixed(2) + " مگابایت";
    } else if (bytes >= 1024) {
        bytes = (bytes / 1024).toFixed(2) + " کیلوبایت";
    } else if (bytes > 1) {
        bytes = bytes + " bytes";
    } else if (bytes == 1) {
        bytes = bytes + " byte";
    } else {
        bytes = "0 bytes";
    }
    return bytes;
}

export const generateRandomString = () => {
    const characters =
        "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    let randomString = "";

    for (let i = 0; i < 32; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        randomString += characters.charAt(randomIndex);
    }

    return randomString;
};

export const postData = (iframe, data, target) => {
    if (iframe) {
        iframe.contentWindow.postMessage(data, target);
    } else {
        console.error('Iframe not found.');
    }

}

export const createIframe = (target, src) => {
    const iframe = document.createElement("iframe");
    iframe.id = "client_iframe";
    iframe.src = src;
    iframe.width = '1';
    iframe.height = '1';
    target.append(iframe);
}
const handleMessageEvent = (e) => {
    if (e.origin !== e.data.origin) {
        return;
    } else if (e.data.token) {
        Cookies.remove("token");
        Cookies.set("token", e.data.token);
    }
};

export const addMessageEventListener = () => {
    window.addEventListener('message', handleMessageEvent);
};

export const removeMessageEventListener = () => {
    window.removeEventListener('message', handleMessageEvent);
};

export const  generateRandomString=()=> {
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let randomString = '';

    for (let i = 0; i < 32; i++) {
      const randomIndex = Math.floor(Math.random() * characters.length);
      randomString += characters.charAt(randomIndex);
    }

    return randomString;
  }

export const  secondsToTimeFormat=(time)=> {
    const seconds=Math.floor(time);
    const pad = (num) => String(num).padStart(2, "0");
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const remainingSeconds = seconds % 60;

    return `${pad(hours)}:${pad(minutes)}:${pad(remainingSeconds)}`;
}

