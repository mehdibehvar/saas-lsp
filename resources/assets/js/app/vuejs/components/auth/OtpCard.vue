<script setup>
import {
  defineProps,
  defineEmits,
  ref,
  onMounted,
  onUnmounted,
  watch,
} from 'vue';
import { endLoading, startLoading } from '../../../utilities/loading';
import { post } from '../../../utilities/httpClient/httpClient';
import Cookies from 'js-cookie';
import { Form } from 'vee-validate';
import { authApi } from '../../../utilities/apiPath';
import { postData } from '../../../utilities/common';
import { lspDomain, lspOrigin } from './useAuth';
import Button from './common/Button.vue';
import { useOtpManagment } from './useOtpManagment';
import { useAuthStore } from '../../stores/authStore';
import { deleteTokenCookies } from '../../../utilities/logout';
import { messages } from '../../../utilities/static-messages';
import InputOtp from 'primevue/inputotp';
const clientIframe = document.getElementById('client_iframe');
const props = defineProps({
  prevCard: String,
  clientUrl: String,
  help: String,
});
const { expireAt, uniqueKey } = useAuthStore();
const reSendTokenBtnRef = ref(null);
const otpCode = ref('');
const isMobileDevice = ref(false);
const submitVerifFormBtn = ref(null);
const emit = defineEmits(['goToCard']);
const {
  countDownTimer,
  resetOtpInputs,
  isBtnDisabled,
  startCountDown,
  resendCode,
  clearOtpInterval,
} = useOtpManagment();
const goToCard = (cardName, uniqueKey, verifideField) => {
  emit('goToCard', { cardName, uniqueKey, verifideField });
};
// Detect if user is on a mobile device
const checkDeviceType = () => {
  isMobileDevice.value =
    /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
      navigator.userAgent,
    ) || window.innerWidth <= 768;
};
const handleSetOtp = (e) => {
  if (otpCode.value.length === 6) {
    handleSubmit();
  }
};
const handleKeyDown = (event) => {
  const isBackspace = event.key === 'Backspace';
  const currentInput = event.target;
  const currentIndex = [...currentInput.parentNode.children].indexOf(
    currentInput,
  );

  if (isBackspace && currentIndex > 0) {
    const previousInput = currentInput.parentNode.children[currentIndex - 1];

    if (currentInput.value === '') {
      previousInput.focus();

      event.preventDefault();
    } else {
      otpCode.value =
        otpCode.value.slice(0, currentIndex - 1) +
        otpCode.value.slice(currentIndex);
      currentInput.value = '';
      previousInput.focus();
      event.preventDefault();
    }
  } else if (isBackspace && currentIndex == 0) {
    currentInput.value = '';
  }
};

const handleSubmit = async () => {
  const otpValue = otpCode.value;
  const data = { unique_key: uniqueKey, password: otpValue, auth_type: 'otp' };
  try {
    startLoading(submitVerifFormBtn.value);
    const response = await post(authApi.AUTH, data);
    if (response.status) {
      if (props.prevCard === 'onboarding_card') {
        goToCard('onboarding_card', '', uniqueKey);
        toast('تایید شد');
        return;
      }

      deleteTokenCookies();
      Cookies.set('token', response.result.auth.token, {
        expires: expireAt,
        domain: lspDomain,
      });
      endLoading(submitVerifFormBtn.value);
      postData(
        clientIframe,
        { token: response.result.auth.token, origin: lspOrigin },
        props.clientUrl,
      );
      toast(response.message.text);
      Cookies.remove('currentCard');
      Cookies.remove('uniqueKey');
      const redirectPath = response.result.redirect_path;
      window.location.href = `${redirectPath}`;
    } else {
      endLoading(submitVerifFormBtn.value);
      toast(
        response.message.text
          ? response.message.text
          : messages.SOMETHING_WENT_WRONG,
        'danger',
      );
    }
  } catch (error) {
    console.log(error);
  }
};

onMounted(() => {
  checkDeviceType();
  startCountDown();
  window.addEventListener('resize', checkDeviceType);
});
onUnmounted(() => {
  clearOtpInterval();
  window.removeEventListener('resize', checkDeviceType);
});
watch(
  () => resetOtpInputs.value,
  (prev) => {
    otpCode.value = '';
  },
);
</script>

<template>
  <Form autocomplete="off" class="card form-card">
    <div class="header d-flex align-items-center">
      <Button
        text="بازگشت"
        className="outlined sm hover-anim"
        @handleClick="goToCard(prevCard)"
        iconClass="si-arrow-right-r mb-0  fs-20"
      ></Button>
    </div>
    <div class="fields-frame">
      <small class="t-small mt-neg-12">
        کد فرستاده شده برای <span class="user-login"> {{ uniqueKey }} </span> را
        وارد کنید
      </small>
      <div class="ltr">
        <InputOtp
          v-if="isMobileDevice"
          v-model="otpCode"
          @change="handleSetOtp"
          @keydown="handleKeyDown"
          :length="6"
          integerOnly
        />
        <InputOtp v-else v-model="otpCode" @change="handleSetOtp" :length="6" />
      </div>
      <button
        ref="submitVerifFormBtn"
        type="button"
        class="btn-primary w-100 btn-submit"
        @click="handleSubmit"
      >
        <span>ادامه</span><i class="si-arrow-left-r"></i>
      </button>
      <button
        :disabled="isBtnDisabled"
        ref="reSendTokenBtnRef"
        type="button"
        class="btn-outline-primary w-100 send-code"
        @click="resendCode(uniqueKey, reSendTokenBtnRef)"
      >
        <i class="si-comment-text-r"></i>
        <span>ارسال مجدد (</span>
        <span
          ><span class="text-danger-85 countdown-num">{{
            countDownTimer
          }}</span>
          ثانیه</span
        >
        <span>)</span>
      </button>

      <Button
        v-if="prevCard === 'priority_one_card'"
        text="ورود با رمز ثابت"
        className="disabeled w-100 mt-2"
        @handleClick="goToCard('pass_card')"
        iconClass="si-arrow-left-r mb-0  fs-20"
      ></Button>

      <small v-if="props.help" class="help-text">
        {{ props.help }}
      </small>
    </div>
  </Form>
</template>
