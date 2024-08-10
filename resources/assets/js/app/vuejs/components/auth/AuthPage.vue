<script setup>
import Loading from "vue-loading-overlay";
import OtpCard from "./OtpCard.vue";
import PriorityOneCard from "./PriorityOneCard.vue";
import PriorityTwoCard from "./PriorityTwoCard.vue";
import { defineComponent, ref, onBeforeMount } from "vue";
import { authApi } from "../../../utilities/apiPath";
import { get } from "../../../utilities/httpClient/httpClient";
import { createIframe } from "../../../utilities/common";
import { URLS, expireDays } from "./useAuth";
import PassCard from "./PassCard.vue";
import RetriveCard from "./RetriveCard.vue";
import { useAuthStore } from "../../stores/authStore";
import Cookies from "js-cookie";
import ErrorMsg from "./common/ErrorMsg.vue";

defineComponent({
    components: {
        Loading,
        OtpCard,
        PriorityOneCard,
        PriorityTwoCard,
        ErrorMsg
    },
});

const authStore = useAuthStore();
////refs////
const isLoading = ref(false);
const showErrorMsg = ref(false);
const clientUrl = ref(URLS.CLIENT_URL)
const authSetting = ref({
    loginFields: {
        priority1: {
            help: "",
            authType: "",
            field: {
                name: "",
                validation: {
                    pattern: "",
                    message: ""
                },
                configs: {
                    placeholder: "",
                    label: "",
                    require: true
                }
            }
        },
        priority2: {
            authType: "",
            field: {
                name: "",
                validation: [],
                configs: {
                    placeholder: "",
                    label: "",
                    require: false
                }
            }
        }
    },
    authTitle: "",
    otp: {
        enable: true,
        codeLen: 6
    },
    expireAt: ""
});
const currentInitial = Cookies.get('currentCard') ? Cookies.get('currentCard') : "priority_one_card"
const currentCard = ref(currentInitial);
const prevCard = ref('priority_one_card');
let otpHelp = ref('');
const defaultError = 'متاسفانه مشکلی پیش آمده است. لطفا مجدد تلاش کنید.';

const getAuthSetting = async () => {
    try {
        isLoading.value = true;
        const response = await get(authApi.SETTING);
        if (response.status) {
            authSetting.value = response.result;
            authStore.setExpireAt(expireDays(authSetting.value.expireAt))
            isLoading.value = false;

            otpHelp = authSetting.value.loginFields.priority1.help;
            if (authSetting.value.loginFields.priority2.authType == 'otp') {
                otpHelp = authSetting.value.loginFields.priority2.help;
            }

        } else {
            const err = response.message.text ? response.message.text : defaultError;
            toast(err, 'danger');
            isLoading.value = false;
            showErrorMsg.value = true;
        }
    } catch (error) {
        isLoading.value = false;
        toast(defaultError);
        console.log(error);
    }
};

const setCurrentCard = (data) => {
    prevCard.value = currentCard.value;
    currentCard.value = data.cardName;
    Cookies.set("currentCard", data.cardName);
    if (data.uniqueKey) {
        Cookies.set("uniqueKey", data.uniqueKey);
        authStore.setUniqueKey(data.uniqueKey);
    }
}

onBeforeMount(() => {
    const target = document.getElementById('app');
    createIframe(target, clientUrl.value);
    getAuthSetting();
});
</script>

<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxxl-4 col-xxl-5 col-xl-6 col-lg-7 col-md-9">
                <div class="card">
                    <div class="card-info flex-row justify-content-center">
                        <a class="item right active">
                            <div class="text d-flex">
                                <span class="title">ورود <small class="fs-16 fw-700 px-1"> | </small> عضویت</span>
                            </div>
                        </a>
                    </div>
                    <ErrorMsg v-if="showErrorMsg"></ErrorMsg>
                    <!-- /////login cards -->
                    <div v-else class="content align-items-center">
                        <Loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true"
                            :backgroundColor="'var(--primary)'" :color="'var(--primary)'" />
                        <div v-if="!isLoading">
                            <PriorityOneCard :clientUrl="clientUrl" v-if="currentCard === 'priority_one_card'"
                                :priority1="authSetting.loginFields.priority1" :authTitle="authSetting.authTitle"
                                @goToCard="setCurrentCard">
                            </PriorityOneCard>
                            <PriorityTwoCard v-if="currentCard === 'priority_two_card'" :clientUrl="clientUrl"
                                :authTitle="authSetting.authTitle" :priority2="authSetting.loginFields.priority2"
                                @goToCard="setCurrentCard">
                            </PriorityTwoCard>
                            <OtpCard v-if="currentCard === 'otpCard'" :clientUrl="clientUrl" :prevCard="prevCard"
                                @goToCard="setCurrentCard" :help="otpHelp">
                            </OtpCard>
                            <PassCard v-if="currentCard === 'pass_card'" :prevCard="prevCard"
                                :priority1="authSetting.loginFields.priority1" @goToCard="setCurrentCard"
                                @resetPrevCard="() => prevCard.value = 'priority_one_card'" :clientUrl="clientUrl">
                            </PassCard>
                            <RetriveCard v-if="currentCard === 'retrive_card'" :prevCard="prevCard"
                                @goToCard="setCurrentCard" :clientUrl="clientUrl">
                            </RetriveCard>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style lang="scss">
// .card {
//     @media (max-width:575.98px) {
//         .auth-title {
//             font-size: 16px !important;
//         }

//     }

// }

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
    }
}

</style>
