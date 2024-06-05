<script setup>
import Loading from "vue-loading-overlay";
import OtpCard from "./OtpCard.vue";
import { defineComponent, ref, onBeforeMount } from "vue";
import {
    authApi,
} from "../../../utilities/apiPath";
import {
    get,
} from "../../../utilities/httpClient/httpClient";
import OnboardingForm from "./OnboardingForm.vue";
import { expireDays } from "./useAuth";

defineComponent({
    components: {
        Loading,
        OtpCard,
    },
});
const props = defineProps({
    mobileVerified: Boolean,
    emailVerified: Boolean
});

////refs////
const isLoading = ref(false);
const uniqueKey = ref(null);
const expireAt = ref(0);
const authSetting = ref({
    registrationFields: {},
    OTP: {
        enable: true,
        codeLen: 6
    }
});
const userInfo = ref(null);
const currentCard = ref("onboarding_card");

const getAuthSetting = async () => {
    try {
        isLoading.value = true;
        const response = await get(authApi.SETTING);
        const userInfoRes = await get(authApi.PROFILE);
        if (response.status && userInfoRes.status) {
            authSetting.value = response.result;
            expireAt.value = expireDays(authSetting.value.expireAt);
            userInfo.value = userInfoRes.result;
            isLoading.value = false;
            console.log(authSetting);
            console.log(authSetting.value);
            console.log(authSetting.value.registrationFields);
        } else {
            toast('خطایی رخ داده', 'danger');
            isLoading.value = false;
        }
    } catch (error) {
        isLoading.value = false;
        toast('خطایی رخ داده');
        console.log(error);
    }
};

const setCurrentCard = (data) => {
    currentCard.value = data.cardName;
    if (data.uniqueKey) {
        uniqueKey.value = data.uniqueKey;
    }
}

onBeforeMount(() => {
    getAuthSetting();
})
</script>

<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card">
                    <div class="card-info flex-row justify-content-center">
                        <a class="item right active">
                            <div class="text d-flex">
                                <span class="title">تکمیل اطلاعات</span>
                            </div>
                        </a>
                    </div>
                    <!-- /////onboarding card -->
                    <div class="content pt-0">
                        <Loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true"
                            :backgroundColor="'var(--primary)'" :color="'var(--primary)'" />
                        <div v-if="!isLoading">
                            <OnboardingForm 
                                :mobileVerified="mobileVerified" 
                                :emailVerified="emailVerified" 
                                v-show="currentCard === 'onboarding_card'" 
                                :userInfo="userInfo" 
                                @goToCard="setCurrentCard"  
                                :registrationFields="authSetting.registrationFields" />
                            <OtpCard prevCard="onboarding_card" 
                                :uniqueKey="uniqueKey" 
                                v-if="currentCard === 'otpCard'" 
                                @goToCard="setCurrentCard">
                            </OtpCard>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style lang="scss">
.auth-inputs {
    display: flex;
    flex-direction: column;
    gap: 0 !important;

    .error-message {
        padding: 0;
        color: var(--danger);
        font-size: 14px;
    }
}
</style>
