<script setup>
import { Field, ErrorMessage } from 'vee-validate';
import { ref } from 'vue';
import { useAuthManagment } from '../useAuthManagment';
import { useAuthStore } from '../../../stores/authStore';


const props = defineProps({
    fieldName: String,
    type: String,
    labelText: String,
    iconClass: String,
    priority: String,
    showforgetButton:{
        Boolean,
        default:true
    },
    
});
const {uniqueKey}=useAuthStore();
const showPass=ref('si-eye-r')
const fieldVal=ref('')
const sendTokenBtnRef = ref(null);
const handleShowPass=()=>{
    showPass.value=showPass.value==='si-eye-r'?'si-eye-slash-r':'si-eye-r'
}
const emit = defineEmits(["goToRetrive"]);
const goToCard = (cardName, uniqueKey) => {
    emit("goToRetrive", { cardName, uniqueKey });
}
const { sendToken } = useAuthManagment('', '', sendTokenBtnRef, goToCard);

const handleGoToRetriveCard=()=>{
    if (props.priority==='password') {
        sendToken({uniqueKey:fieldVal.value,retrivePass:true})
    }else{
        sendToken({uniqueKey:uniqueKey,retrivePass:true})
    }
}
</script>

<template>
    <div class="input auth-field lg">
        <i v-if="iconClass" class="icon" :class="iconClass"></i>
      <template v-if="type==='password'">
        <i  @click="handleShowPass" class="icon pass-icon  fs-20" :class="showPass"></i>
        <Field  :name="fieldName" :type="showPass==='si-eye-r'?'password':'text'"  class="ltr en-number" />
      </template>
        <Field v-else :name="fieldName" v-model="fieldVal"  class="ltr en-number" />
        <label class="field-label">{{ labelText }}</label>
        <a v-if="showforgetButton" ref="sendTokenBtnRef" @click="handleGoToRetriveCard" className="btn boarder-right-btn px-4">
            فراموش کردید؟
        </a>
    </div>
    <ErrorMessage class="error-message" :name="fieldName" />
</template>

<style lang="scss">
.auth-field {
    position: relative;

    .icon {
        position: absolute;
        top: 50%;
        right: -10px;
        transform: translateY(-50%);
      &.pass-icon{
        cursor: pointer;
        z-index: 10;
      }
    }

   .field-label{
        right: calc(var(--input-padding-single)* 1.5);
    }
    &.focus{
        .field-label{
         padding-top: 2px;
    }
    }
    .boarder-right-btn {
        border: 0;
        border-right: 1px solid var(--primary);
        cursor: pointer;
        border-radius: 0;
         &.spinner-left{
          background: var(--primary-30);
         }
    }
}
</style>
