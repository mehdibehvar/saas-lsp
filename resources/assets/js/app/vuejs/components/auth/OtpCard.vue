<script setup>
import { defineProps, defineEmits, ref, onMounted } from 'vue';
import { endLoading, startLoading } from "../../../utilities/loading";
import { post } from "../../../utilities/httpClient/httpClient";
import Cookies from "js-cookie";
import { Form } from 'vee-validate';
import { authApi } from '../../../utilities/apiPath';
import { postData } from '../../../utilities/common';
import { lspDomain, lspOrigin } from './useAuth';
import Button from './Button.vue';
const clientIframe=document.getElementById('client_iframe');
const props = defineProps({
    uniqueKey: String,
    prevCard: String,
    clientUrl: String,
    help: String,
    expireAt:Number
});
const reSendTokenBtnRef = ref(null);
const otpCode = ref(Array(6).fill(''));
const submitVerifFormBtn = ref(null);
const countDownTimer = ref(120);
const isBtnDisabled = ref(true);
const intervalId = ref(null);
const emit = defineEmits(["goToCard"]);

const goToCard = (cardName,uniqueKey,verifideField) => {
    emit("goToCard", {cardName,uniqueKey,verifideField});
}
const startCountDown = () => {
    if (intervalId.value) {
        clearInterval(intervalId.value);
    }
    intervalId.value = setInterval(() => {
        if (countDownTimer.value > 0) {
            countDownTimer.value -= 1;
        } else {
            clearInterval(intervalId.value);
            isBtnDisabled.value = false;
        }
    }, 1000);
};
const handleInput = (value, index, e) => {
    const otpInputs = document.querySelectorAll('.jump-next');
    otpCode.value[index] = value;
    if (index < otpInputs.length - 1) {
        otpInputs[index + 1].focus();
    } else {
        const lastValue=$(otpInputs[otpInputs.length - 1]).val();
        if (!lastValue) {
            return; 
        }
        handleSubmit();
    }

}
const handleBackspace = (value, index, e) => {
    const otpInputs = document.querySelectorAll('.jump-next');
    if (e.which === 8 && index > 0) {
        otpCode.value[index] = '';
        otpInputs[index - 1].focus();
        return;
    }
}

const handlePaste = (e) => {
    e.preventDefault();
    const clipboardData = e.clipboardData || window.clipboardData;
    const pastedText = clipboardData.getData('text');

    const digits = toEnNumber(pastedText).replace(/\D/g, '').split('').slice(0, 6);

    const otpInputs = document.querySelectorAll('.jump-next');

    for (let i = 0; i < Math.min(digits.length, otpInputs.length); i++) {
        otpCode.value[i] = digits[i];
    }

    otpInputs[Math.min(digits.length, otpInputs.length) - 1].focus();
    handleSubmit();
}

const handleSubmit = async () => {
    const otpValue = otpCode.value.join('');
    const data = { unique_key: props.uniqueKey, password: otpValue, auth_type: "otp" }
    try {
        startLoading(submitVerifFormBtn.value)
        const response = await post(authApi.AUTH, data);
        if (response.status) {
            if(props.prevCard==='onboarding_card'){
               goToCard('onboarding_card','',props.uniqueKey);
               toast("تایید شد"); 
               return
            }
            Cookies.set("token", response.result.auth.token,{expires: props.expireAt,domain:lspDomain});
            endLoading(submitVerifFormBtn.value);
            postData(clientIframe,{token:response.result.auth.token,origin:lspOrigin},props.clientUrl)   
            toast("شما با موفقیت لاگین شدین");
            const redirectPath = response.result.redirect_path;
            window.location.href = `${redirectPath}`;
        } else {
            endLoading(submitVerifFormBtn.value);
            toast(response.message.text, "danger");
        }
    } catch (error) {
        console.log(error);
    }
}

const resendCode = async () => {
    try {
        startLoading(reSendTokenBtnRef.value)
        const response = await post(authApi.SENDTOKEN, { unique_key: props.uniqueKey });
        if (response.status) {
            endLoading(reSendTokenBtnRef.value);
            toast("کد مجددا ارسال شد");
            countDownTimer.value=120;
            isBtnDisabled.value=true;
            startCountDown();
        } else {
            endLoading(reSendTokenBtnRef.value);
            toast(response.message.text, "danger");
        }
    } catch (error) {
        console.log(error);
    }
}
onMounted(()=>{
    startCountDown()
})
</script>

<template>
    <Form class="card wizard-item">
        <div class="header d-flex align-items-center">
            <Button text="بازگشت" className="outlined sm hover-anim" @handleClick="goToCard(prevCard)" iconClass="si-arrow-right-r mb-0  fs-20"></Button>
        </div>
        <div class="fields-frame">
            <small class="t-small mt-neg-12">کد فرستاده شده برای
                ( <span class="user-login">{{ uniqueKey }}</span> ) را وارد کنید</small>
            <div class="inputs number ltr">
                <input v-for="(input, index) in Array(6).fill('')" :key="index" v-model="otpCode[index]" type="text"
                    inputmode="numeric" maxlength="1" class="text-center jump-next en-number" placeholder="-"
                    @input="(e) => handleInput(otpCode[index], index, e)" @paste="handlePaste"
                    @keyup="(e) => handleBackspace(otpCode[index], index, e)" />
            </div>
            <button ref="submitVerifFormBtn" type="button" class="btn-primary w-100 btn-submit" @click="handleSubmit">
                <span>ادامه</span><i class="si-arrow-left-r"></i>
            </button>
            <button :disabled="isBtnDisabled" ref="reSendTokenBtnRef" type="button" class="btn-outline-primary w-100 send-code" @click="resendCode">
                <i class='si-comment-text-r'></i>
                <span>ارسال مجدد (</span>
                <span><span class="text-danger-85">{{ countDownTimer }}</span> ثانیه</span>
                <span>)</span>
            </button>
            
            <Button v-if="prevCard='priority_one_card'" text="ورود با رمز ثابت" className="disabeled w-100 mt-2" @handleClick="goToCard('pass_card')"
                iconClass="si-arrow-left-r mb-0  fs-20"></Button> 

            <small v-if="props.help" class="help-text">
                {{ props.help }}
            </small>
        </div>
    </Form>
</template>
