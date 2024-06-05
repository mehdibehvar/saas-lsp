<script setup>
import { defineProps, defineEmits, ref } from "vue";
import { Form, Field, ErrorMessage } from 'vee-validate';
import { createValidationSchema } from "./createValidation.js";
import { useAuthManagment } from "./useAuthManagment.js";

const props = defineProps({
    authTitle: String,
    priority2: Object,
    clientUrl: String,
    expireAt: Number,
});

const sendTokenBtnRef = ref(null);
const submitBtnRef = ref(null);

const emit = defineEmits(["goToCard"]);

const schema = createValidationSchema(props.priority2);

const goToCard = (cardName, uniqueKey) => {
    emit("goToCard", { cardName, uniqueKey });
}

const { handleSubmitWithPassword, sendToken } = useAuthManagment(props.clientUrl, props.expireAt, submitBtnRef, sendTokenBtnRef, goToCard);

function onInvalidSubmit() {
    toast("لطفا فرم را بادقت پر کنید.", 'warning');
}
</script>

<template>
    <Form v-if="priority2.authType === 'password'"
          @submit="(values) => handleSubmitWithPassword(values)" 
          @invalid-submit="onInvalidSubmit" 
          :validation-schema="schema"  
          class="card">
        <i class="icon si-tablet-r"></i>
        <h3 class="title">{{ authTitle }}</h3>
        <div>
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <label>{{ priority2.field.configs.placeholder }}</label>
                </div>
                <ErrorMessage class="error-message" name="uniqueKey"/>
            </div>
            <div class="inputs auth-inputs">
                <div class="input lg align-items-center">
                    <Field name="password" type="password" class="ltr password-input" />
                    <label>رمز عبور</label>
                </div>
                <ErrorMessage class="error-message" name="password" />
            </div>
            <button ref="submitBtnRef" type="submit" class="btn-primary w-100 btn-submit">
                <span>ورود یا ثبت نام</span><i class="si-arrow-left-r"></i>
            </button>
            <button type="button" @click="goToCard('priority_one_card')" class="btn-outline-primary w-100">
                <i class='si-comment-text-r'></i>
                ورود با استفاده از کد یک بارمصرف
            </button>
            <small v-if="priority2.help" class="help-text">
                {{ priority2.help }}
            </small>
        </div>
    </Form>
    <Form v-if="priority2.authType === 'otp'"   
          @submit="(values) => sendToken(values)"
          @invalid-submit="onInvalidSubmit"
          class="card">
        <i class="icon si-tablet-r"></i>
        <h3 class="title">{{ authTitle }}</h3>
        <div>
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <label>{{ priority2.field.configs.label }}</label>
                </div>
                <ErrorMessage class="error-message" name="uniqueKey" />
            </div>
            <button ref="sendTokenBtnRef" type="submit" class="btn-outline-primary w-100">
                <i class='si-comment-text-r'></i>
                دریافت کد یک بارمصرف
            </button>
            <button @click="goToCard('priority_one_card')" class="btn-primary w-100">
                <span>ورود با رمز ثابت</span><i class="si-arrow-left-r"></i>
            </button>
            <small v-if="priority2.help" class="help-text">
                {{ priority2.help }}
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
