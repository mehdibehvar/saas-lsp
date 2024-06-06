<script setup>
import { defineProps, defineEmits, ref } from "vue";
import { Form, Field, ErrorMessage } from 'vee-validate';
import {  createValidationSchema } from "./createValidation.js";
import { useAuthManagment } from "./useAuthManagment.js";
import Button from "./Button.vue";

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

const { sendToken } = useAuthManagment(props.clientUrl, props.expireAt, submitBtnRef, sendTokenBtnRef, goToCard);
const handleGoToPassCard=(values)=>{
    goToCard('pass_card',values.uniqueKey)
}
function onInvalidSubmit({ values, errors, results }) {
    toast("لطفا فرم را بادقت پر کنید.",'warning');
}
</script>

<template>
    <Form v-if="priority2.authType === 'password'" @submit="(values) => handleGoToPassCard(values)"
        @invalid-submit="onInvalidSubmit" :validation-schema="schema" class="card">
        <i class="icon si-tablet-r"></i>
        <h3 class="title">{{ authTitle }}</h3>
        <div class="fields-frame">
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <label>{{ priority2.field.configs.placeholder }}</label>
                    <Button text="فراموش کردید؟" className="boarder-right px-4"></Button>
                </div>
                <ErrorMessage class="error-message" name="uniqueKey" />
            </div>
            <button ref="submitBtnRef" type="submit" class="btn-primary w-100 btn-submit">
                <span>ورود یا ثبت نام</span><i class="si-arrow-left-r"></i>
            </button>
            <small v-if="priority2.help" class="help-text">
                {{ priority2.help }}
            </small>
        </div>
    </Form>
    <Form v-if="priority2.authType === 'otp'" @submit="(values) => sendToken(values)" @invalid-submit="onInvalidSubmit"
        :validation-schema="schema" class="card">
        <i class="icon si-tablet-r"></i>
        <h3 class="title">{{ authTitle }}</h3>
        <div class="fields-frame">
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <label>{{ priority2.field.configs.label }}</label>
                </div>
                <ErrorMessage class="error-message" name="uniqueKey" />
            </div>
            <Button ref="sendTokenBtnRef" type="submit" text="دریافت کد یک بارمصرف" className="btn-outline-primary w-100"
            iconClass="si-comment-text-r mb-0  fs-20"></Button>
            <Button text="ورود با رمز ثابت" className="disabeled w-100"
            @handleClick="goToCard('priority_one_card')" iconClass="si-arrow-left-r mb-0  fs-20"></Button>
            <small v-if="priority2.help" class="help-text">
                {{ priority2.help }}
            </small>
        </div>
    </Form>
</template>

