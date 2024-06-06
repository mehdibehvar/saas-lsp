// useAuth.js
import { post } from "../../../utilities/httpClient/httpClient.js";
import Cookies from "js-cookie";
import { endLoading, startLoading } from "../../../utilities/loading.js";
import { postData } from "../../../utilities/common.js";
import { authApi } from "../../../utilities/apiPath.js";
import { lspDomain, lspOrigin } from "./useAuth.js";
export const useAuthManagment = (
    clientUrl,
    expireAt,
    submitBtnRef,
    sendTokenBtnRef,goToCard
) => {
    const clientIframe = document.getElementById("client_iframe");

    const authRequest=async(data)=>{
        try {
            startLoading(submitBtnRef.value);
            const response = await post(authApi.AUTH, data);
            if (response.status) {
                Cookies.set("token", response.result.auth.token, {
                    expires: expireAt,
                    domain: lspDomain,
                });
                endLoading(submitBtnRef.value);
                postData(
                    clientIframe,
                    { token: response.result.auth.token, origin: lspOrigin },
                    clientUrl
                );
                toast(response.message.text);
                const redirectPath = response.result.redirect_path;
                window.location.href = `${redirectPath}`;
            } else {
                endLoading(submitBtnRef.value);
                toast(response.message.text, "danger");
            }
        } catch (error) {
            console.error(error);
        }
    }
    const handleSubmitWithPassword = async (values) => {
        const data = {
            password: values.password,
            unique_key: values.uniqueKey,
            auth_type: "password",
        };
       authRequest(data)
    };
    const sendToken = async (values) => {
        const unique_key = values.uniqueKey;
        try {
            sendTokenBtnRef.value.$el.classList.add('spinner-left')
            const response = await post(authApi.SENDTOKEN, { unique_key });
            if (response.status) {
                sendTokenBtnRef.value.$el.classList.remove('spinner-left')
                toast(response.message.text);
                goToCard("otpCard", unique_key);
            } else {
                sendTokenBtnRef.value.$el.classList.remove('spinner-left')
                toast(response.message.text, "danger");
            }
        } catch (error) {
            console.log(error);
        }
    };
    return {
        handleSubmitWithPassword,
        sendToken,goToCard
    };
};
