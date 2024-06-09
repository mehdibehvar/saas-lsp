// useAuth.js
import { post, put } from "../../../utilities/httpClient/httpClient.js";
import Cookies from "js-cookie";
import { endLoading, startLoading } from "../../../utilities/loading.js";
import { postData } from "../../../utilities/common.js";
import { authApi } from "../../../utilities/apiPath.js";
import { lspDomain, lspOrigin } from "./useAuth.js";
import { useAuthStore } from "../../stores/authStore.js";
export const useAuthManagment = (
    clientUrl,
    submitBtnRef,
    sendTokenBtnRef,
    goToCard
) => {
    const clientIframe = document.getElementById("client_iframe");
    const {expireAt} = useAuthStore();
    const authRequest=async(url,data,btnRef)=>{
        try {
            startLoading(btnRef.value);
            const response = await post(url, data);
            if (response.status) {
                Cookies.remove("token");
                Cookies.set("token", response.result.auth.token, {
                    expires: expireAt,
                    domain: lspDomain,
                });
                endLoading(btnRef.value);
                postData(
                    clientIframe,
                    { token: response.result.auth.token, origin: lspOrigin },
                    clientUrl
                );
                toast(response.message.text);
                const redirectPath = response.result.redirect_path;
                window.location.href = `${redirectPath}`;
            } else {
                endLoading(btnRef.value);
                toast(response.message.text, "danger");
            }
        } catch (error) {
            console.error(error);
        }
    }
    const authPutRequest=async(url,data,btnRef)=>{
        try {
            startLoading(btnRef.value);
            const response = await put(url, data);
            if (response.status) {
                Cookies.remove("token");
                Cookies.set("token", response.result.auth.token, {
                    expires: expireAt,
                    domain: lspDomain,
                });
                endLoading(btnRef.value);
                postData(
                    clientIframe,
                    { token: response.result.auth.token, origin: lspOrigin },
                    clientUrl
                );
                toast(response.message.text);
                const redirectPath = response.result.redirect_path;
                window.location.href = `${redirectPath}`;
            } else {
                endLoading(btnRef.value);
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
       authRequest(authApi.AUTH,data,submitBtnRef)
    };
    const sendToken = async (values) => {
        const unique_key = values.uniqueKey;
        try {
            startLoading(sendTokenBtnRef.value)
            sendTokenBtnRef.value.$el?.classList.add('spinner-left')
            const response = await post(authApi.SENDTOKEN, { unique_key });
            if (response.status) {
                endLoading(sendTokenBtnRef.value)
                sendTokenBtnRef.value.$el?.classList.remove('spinner-left')
                toast(response.message.text);
                if (values.retrivePass) {
                    goToCard("retrive_card", unique_key);
                }else{
                    goToCard("otpCard", unique_key);
                }
            } else {
                endLoading(sendTokenBtnRef.value)
                sendTokenBtnRef.value.$el?.classList.remove('spinner-left')
                toast(response.message.text, "danger");
            }
        } catch (error) {
            console.log(error);
        }
    };
    return {
        handleSubmitWithPassword,
        sendToken,goToCard,authRequest,authPutRequest
    };
};
