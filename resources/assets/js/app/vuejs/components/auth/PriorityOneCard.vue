<script setup>
import { defineProps, defineEmits, ref } from "vue";
import { Form, Field, ErrorMessage } from 'vee-validate';
import { createValidationSchema } from "./createValidation.js";
import { useAuthManagment } from "./useAuthManagment.js";
import Button from "./Button.vue";

const props = defineProps({
    authTitle: String,
    priority1: Object,
    clientUrl: String,
    expireAt: Number,
});

const emit = defineEmits(["goToCard"]);

const submitBtnRef = ref(null);
const sendTokenBtnRef = ref(null);

const schema = createValidationSchema(props.priority1);

const goToCard = (cardName, uniqueKey) => {
    emit("goToCard", { cardName, uniqueKey });
}

const { sendToken } = useAuthManagment(props.clientUrl, props.expireAt, submitBtnRef, sendTokenBtnRef, goToCard);
const handleGoToPassCard = (values) => {
    goToCard('pass_card', values.uniqueKey)
}
function onInvalidSubmit() { 
    toast("لطفا فرم را بادقت پر کنید.", 'warning');
}
</script>

<template>
    <Form v-if="priority1.authType === 'otp'" @submit="(values) => sendToken(values)" @invalid-submit="onInvalidSubmit"
        :validation-schema="schema" class="card">
        <i class="icon si-tablet-r"></i>
        <h5 class="title">{{ authTitle }}</h5>
        <div class="fields-frame">
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <label>{{ priority1.field.configs.label }}</label>
                </div>
                <ErrorMessage class="error-message" name="uniqueKey" />
            </div>

            <Button ref="sendTokenBtnRef" type="submit" text="دریافت کد یک بارمصرف" className="btn-outline-primary w-100"
                iconClass="si-comment-text-r mb-0  fs-20"></Button>

            <Button text="ورود با رمز ثابت" className="disabeled w-100" @handleClick="goToCard('priority_two_card')"
                iconClass="si-arrow-left-r mb-0  fs-20"></Button>

            <small v-if="priority1.help" class="help-text">
                {{ priority1.help }}
            </small>
        </div>
    </Form>
    <Form v-else @submit="(values) => handleGoToPassCard(values)" :validation-schema="schema"
        @invalid-submit="onInvalidSubmit" class="card">
        <i class="icon si-tablet-r"></i>
        <h3 class="title">{{ authTitle }}</h3>
        <div class="fields-frame">
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <label>{{ priority1.field.configs.placeholder }}</label>
                    <Button text="فراموش کردید؟" className="boarder-right px-4"
                        ></Button>
                </div>
                <ErrorMessage class="error-message" name="uniqueKey" />
            </div>

            <button ref="submitBtnRef" type="submit" class="btn-primary w-100 btn-submit">
                <span>ورود یا ثبت نام</span><i class="si-arrow-left-r"></i>
            </button>
            <small v-if="priority1.help" class="help-text">
                {{ priority1.help }}
            </small>
        </div>
    </Form>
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

.help-text {
    color: var(--warning);
    font-weight: 600;
}
</style>
