<script setup>
import { Field, ErrorMessage } from 'vee-validate';
import { onMounted, ref } from 'vue';
import { useAuthManagment } from '../useAuthManagment';
import { useAuthStore } from '../../../stores/authStore';


const props = defineProps({
    fieldName: String,
    type: String,
    labelText: String,
    iconClass: String,
    priority: String,
    showforgetButton: {
        Boolean,
        default: true
    },
    justErrorMessage: {
        Boolean,
        default: false
    },
    hasErrorField:{
        Boolean,
        default: true
    }

});
const { uniqueKey } = useAuthStore();
const showPass = ref('si-eye-r');
const fieldValInit = uniqueKey;
const fieldVal = ref(fieldValInit)
const sendTokenBtnRef = ref(null);
const inputRef = ref(null);
const handleShowPass = () => {
    showPass.value = showPass.value === 'si-eye-r' ? 'si-eye-slash-r' : 'si-eye-r'
}
const emit = defineEmits(["goToRetrive"]);
const goToCard = (cardName, uniqueKey) => {
    emit("goToRetrive", { cardName, uniqueKey });
}
const { sendToken } = useAuthManagment('', '', sendTokenBtnRef, goToCard);

const handleGoToRetriveCard = () => {
    if (props.priority === 'password') {
        sendToken({ uniqueKey: fieldVal.value, retrivePass: true })
    } else {
        sendToken({ uniqueKey: uniqueKey, retrivePass: true })
    }
}
onMounted(() => {
    if (inputRef.value) {
        inputRef.value.focus();
    }
})
</script>

<template>
    <div v-if="!justErrorMessage" class="input auth-field lg">
        <i v-if="iconClass" class="icon d-none d-sm-inline" :class="iconClass"></i>
        <template v-if="type === 'password'">
            <i @click="handleShowPass" class="icon pass-icon  fs-20" :class="showPass"></i>
            <Field  autocomplete="new-password"  :name="fieldName" :type="showPass === 'si-eye-r' ? 'password' : 'text'" class="ltr en-number" />
        </template>
        <Field v-else  :name="fieldName" v-model="fieldVal" v-slot="{ field }">
            <input v-bind="field" :type="type" autocomplete="off"  ref="inputRef" class="field-input ltr en-number" />
        </Field> 
        <label class="field-label">{{ labelText }}</label>
        <a v-if="showforgetButton" ref="sendTokenBtnRef" @click="handleGoToRetriveCard"
            className="btn boarder-right-btn px-4">
            فراموش کردید؟
        </a>
    </div>
    <ErrorMessage v-if="hasErrorField" class="error-message" :name="fieldName" />
</template>

<style lang="scss">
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
        }
    }

    .field-label {
        right: calc(var(--input-padding-single)* 1.5);
    }

    &.focus {
        .field-label {
            padding-top: 2px;
        }
    }

    .boarder-right-btn {
        border: 0;
        border-right: 1px solid var(--primary);
        cursor: pointer;
        border-radius: 0;

        &.spinner-left {
            background: var(--primary-30);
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
}
.error-message {
        padding: 0;
        color: var(--danger);
        font-size: 14px;
    }
.error-message {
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
</style>
