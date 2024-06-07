<script setup>
import { defineProps, defineEmits, ref, defineComponent, computed } from "vue";
import { Form, Field, ErrorMessage } from 'vee-validate';
import { createValidationSchema } from "./createValidation.js";
import { useAuthManagment } from "./useAuthManagment.js";
import Button from "./Button.vue";
import Label from "./Label.vue";
import InputGroup from "./InputGroup.vue";

const props = defineProps({
    authTitle: String,
    priority1: Object,
    clientUrl: String,
    uniqueKey: String,
});
defineComponent({
    components: {
        Button,
    },
});
const emit = defineEmits(["goToCard"]);
const goToCard = (cardName, uniqueKey) => {
    emit("goToCard", { cardName, uniqueKey });
}
const submitBtnRef = ref(null);
const otpBtnCard= computed(()=>{
    return props.priority1.authType === 'otp'?'priority_one_card':'priority_two_card'
})
const schema = createValidationSchema('password');

const { handleSubmitWithPassword } = useAuthManagment(props.clientUrl, '', submitBtnRef, '', goToCard);

function onInvalidSubmit() {
    toast("لطفا فرم را بادقت پر کنید.", 'warning');
}
</script>

<template>
    <Form @submit="(values) => handleSubmitWithPassword({ ...values, uniqueKey: props.uniqueKey })"
        :validation-schema="schema" @invalid-submit="onInvalidSubmit" class="card">
        <div>
            <Button :notBtn="true" text="بازگشت" className="outlined sm hover-anim" @handleClick="goToCard('priority_one_card')"
                iconClass="si-arrow-right-r mb-0  fs-20"></Button>
            <div class="fields-frame">
                <Label text="رمز عبور خود را وارد کنید." iconClass="si-lock-2 mb-0 fs-22"></Label>
                <div class="inputs auth-inputs">
                    <!-- <InputGroup fieldName="password" labelText="رمز عبور" ></InputGroup> -->
                    <div class="input lg align-items-center">
                        <Field name="password" type="password" class="ltr password-input" />
                        <label>رمز عبور</label>
                        <Button @click="goToCard('retrive_card')" text="فراموش کردید؟" className="boarder-right px-4" ></Button>
                    </div>
                </div>
                <button ref="submitBtnRef" type="submit" class="btn-primary w-100 btn-submit">
                    <span>ادامه</span><i class="si-arrow-left-r"></i>
                </button>
                <!-- <Button type="submit" text="ادامه" className="btn-primary w-100 btn-submit"
                    iconClass="si-arrow-left-r mb-0  fs-20"></Button> -->
                <Button type="button" text="ورود با استفاده از کد یک بارمصرف" className="disabeled w-100 mt-2"
                    @click="goToCard(otpBtnCard)" iconClass="si-comment-text-r mb-0  fs-20"></Button>

            </div>
        </div>
    </Form>
</template>

<style lang="scss">
.fields-frame{
    display: flex;
    flex-direction: column;
    gap: calc(var(--base-gutter)* 0.75);
    box-shadow: rgba(143, 143, 143, 0.21) 0px 0px 2px 1px;
    border-radius: 4px;
    padding: 20px 15px;
}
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
