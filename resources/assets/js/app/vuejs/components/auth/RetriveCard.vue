<script setup>
import { defineProps, defineEmits, ref, defineComponent } from "vue";
import { Form, Field, ErrorMessage } from 'vee-validate';
import { createValidationSchema } from "./createValidation.js";
import { useAuthManagment } from "./useAuthManagment.js";
import Button from "./Button.vue";

const props = defineProps({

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

const schema = createValidationSchema('password');
const { sendToken } = useAuthManagment(props.clientUrl, props.expireAt, "submitBtnRef", "sendTokenBtnRef", goToCard);

function onInvalidSubmit() {
    toast("لطفا فرم را بادقت پر کنید.", 'warning');
}
</script>

<template>
    <Form  @submit="(values) => sendToken(values)" 
        @invalid-submit="onInvalidSubmit" 
        :validation-schema="schema"
        class="card">
        <i class="icon si-tablet-r"></i>
        <h5 class="title">رمز عبور خود را فراموش کردید، کدام یک از اطلاعات زیر را به خاطر دارید؟</h5>
        <div>
            <div class="header d-flex align-items-center">
           <Button text="بازگشت" className="outlined" @handleClick="goToCard('priority_one_card')" iconClass="si-arrow-right-r mb-0  fs-20"></Button>
        </div>
            <div class="inputs auth-inputs">
                <div class="input lg">
                    <Field name="uniqueKey" class="ltr en-number" />
                    <!-- <label>{{ priority1.field.configs.label }}</label> -->
                </div>
                <ErrorMessage class="error-message" name="uniqueKey" />
            </div>
            <button ref="sendTokenBtnRef" type="submit" class="btn-outline-primary w-100">
                <i class='si-comment-text-r'></i>
                دریافت کد یک بارمصرف
            </button>
        </div>
    </Form>
</template>

