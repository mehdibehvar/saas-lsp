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
import { useAuthStore } from "../../stores/authStore";
import ErrorMsg from "./common/ErrorMsg.vue";

defineComponent({
    components: {
        Loading,
        OtpCard,
    },
});
const props = defineProps({
    apiKey: String,
});
const authStore = useAuthStore();

////refs////
const isLoading = ref(false);
const showErrorMsg = ref(false);
const currentVerifideField = ref('');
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
            userInfo.value = userInfoRes.result;
            isLoading.value = false;
        } else {
            isLoading.value = false;
            showErrorMsg.value = true;
        }
    } catch (error) {
        isLoading.value = false;
        console.log(error);
    }
};

const setCurrentCard = (data) => {
    currentCard.value = data.cardName;
    console.log(data);

    if (data.verifideField) {
        currentVerifideField.value = data.verifideField;
    }
    if (data.uniqueKey) {
        authStore.setUniqueKey(data.uniqueKey);
    }
}

onBeforeMount(() => {
    getAuthSetting();
})

</script>

<template>
    <div class="container on-boarding-page">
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
                    <ErrorMsg v-if="showErrorMsg"></ErrorMsg>

                    <!-- /////onboarding card -->
                    <div v-else class="content pt-0">
                        <Loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true"
                            :backgroundColor="'var(--primary)'" :color="'var(--primary)'" />
                        <div v-if="!isLoading">
                            <OnboardingForm v-show="currentCard === 'onboarding_card'" :apiKey="apiKey"
                                :userInfo="userInfo" @goToCard="setCurrentCard"
                                :registrationFields="authSetting.registrationFields"
                                :currentVerifideField="currentVerifideField" />
                            <OtpCard prevCard="onboarding_card" v-if="currentCard === 'otpCard'"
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
////vue app
.section-auth {
    .error-message {
        padding: 0;
        color: var(--danger);
        font-size: 14px;
    }

    //share
    .auth-field {
        position: relative;

        .icon {
            position: absolute;
            top: 50%;
            right: -10px;
            transform: translateY(-50%);

            &.pass-icon {
                cursor: pointer;
                z-index: 10;
                right: 0;
            }
        }

        .field-label {
            right: calc(var(--input-padding-single)* 1.5);

            &.right-30 {
                right: 30px;
            }
        }

        &.focus {
            .field-label {
                padding-top: 2px;
            }
        }

        @media (max-width: 575.98px) {
            gap: 0px;

            .field-input {
                padding-right: 5px;
                padding-left: 5px;
            }

            .field-label {
                font-size: 12px !important;
                margin-top: 8px;
            }

            .boarder-right-btn {
                font-size: 12px;
                padding: 0 18px 0 14px !important;
            }

            &.focus {
                .field-label {
                    margin-top: 0px;
                    padding-top: 0px;
                }
            }
        }

        .error-message {
            padding: 0;
            color: var(--danger);
            font-size: 14px;

            @media (max-width:575.98px) {
                font-size: 12px;
            }
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px transparent inset !important;
            box-shadow: 0 0 0 1000px transparent inset !important;
            -webkit-text-fill-color: #000 !important;
            transition: background-color 5000s ease-in-out 0s !important;
        }

        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear,
        input[type="password"]::-webkit-credentials-auto-fill-button {
            display: none !important;
        }
    }

    .btn {
        transition: all 0.5s ease-in-out;

        .icon {
            transition: all 0.5s ease-in-out;
        }

        &.disabeled {
            border: 0;
            border-top: 1px solid var(--btn-border);
            border-radius: 0;

            &:hover {
                background: var(--btn-bg);
            }
        }


        &.boarder-right {
            border: 0;
            border-right: 1px solid var(--primary);
            border-radius: 0;
        }

        &.hover-anim {
            &:hover {
                .icon {
                    transform: translateX(50%) !important;
                }
            }
        }

        .boarder-right-btn {
            border: 0;
            border-right: 1px solid var(--primary);
            cursor: pointer;
            border-radius: 0;
        }

        &.i-forget {
            font-size: 14px;
            border-radius: 4px;
            background: #efefef !important;
            color: #555 !important;
            padding: 0 24px 0 24px;

            &.spinner-left {
                padding: 0 24px 0 60px !important;
                background: var(--primary-30);
            }
        }
    }

    .card-label {
        gap: 4px;

        .btn {
            background: var(--btn-bg-hover);

            &-circle {
                width: 32px;
                height: 32px;
            }
        }
    }

    .card {
        &.form-card {
            .fields-frame {
                min-width: 390px;
                display: flex;
                flex-direction: column;
                gap: calc(var(--base-gutter)* 0.75);
                border-radius: 4px;
                padding: 20px 0px;

                .auth-inputs {
                    display: flex;
                    flex-direction: column;
                    gap: 0;

                }

                .help-text {
                    color: var(--warning);
                    font-weight: 600;
                }

                .btn-submit {
                    background: var(--primary);
                }

                // &.pass-frame {}

                @media (max-width:575.98px) {
                    min-width: 280px;
                }
            }
        }

    }

    .on-boarding-page {
        .auth-inputs {
            display: flex;
            flex-direction: column;
            gap: 0 !important;

            .error-message {
                padding: 0;
                color: var(--danger);
                font-size: 14px;
            }

            @media (max-width:575.98px) {
                .input {
                    label {
                        top: 8px;
                    }
                }
            }
        }

        .vpd-day {
            border: none !important;
            ;
        }

        .card {
            &.form-card {
                .fields-container {
                    gap: calc(var(--base-gutter) * 1.4);
                }

                .city-input {
                    border: none !important;
                    padding: 0;

                    div.p-autocomplete {
                        border-left: none !important;
                    }
                }

                .vpd-main {
                    .vpd-input-group {
                        height: 56px !important;
                        border-radius: 0 5px 5px 0;
                        overflow: hidden;

                        input {
                            border-radius: var(--input-radius) 0 0 var(--input-radius);
                        }

                        label.vpd-icon-btn {
                            width: 54px;
                        }
                    }
                }

                .upload-icon {
                    font-size: 36px !important;
                    margin-bottom: 0 !important;
                }

                .input-group {
                    height: 56px !important;
                }

                .avatar-input {
                    label {
                        max-width: 100% !important;
                        width: 100% !important;

                    }
                }

                .need-confirm-container {
                    display: flex !important;
                    justify-content: center;
                    align-items: center;
                    gap: 10px;

                    .open-confirmation {
                        display: flex;
                        align-items: stretch;

                        .verified-icon {
                            border: 1px solid var(--input-border);
                            border-radius: var(--input-radius);
                            height: 55px;
                            width: 55px;
                            display: flex;
                            align-items: center;
                            justify-content: center;

                            .icon {
                                font-size: 20px;
                                color: #1abe1a;
                            }
                        }
                    }
                }
            }
        }

        @media (max-width:575.98px) {
            .auth-inputs {
                .auth-field {
                    .field-label {
                        &.top-sm-neg-2 {
                            top: -2px !important;
                        }
                    }
                }
            }
        }
    }
}
</style>
