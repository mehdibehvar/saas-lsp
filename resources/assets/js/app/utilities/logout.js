import Cookies from "js-cookie";
import { get } from "./httpClient/httpClient";
import { authApi } from "./apiPath";
const logoutBtn=$('#logout_btn');
logoutBtn.on("click",async function () {
    try {
        const response = await get(authApi.LOGOUT);
        if (response.status) {
            Cookies.remove("token", { path: '/', domain: window.location.host }); 
            window.location.href = "/login";
        } else {
            toast('خطایی رخ داده', 'danger');
        }
    } catch (error) {
        toast('خطایی رخ داده')
        console.log(error);
    }
})