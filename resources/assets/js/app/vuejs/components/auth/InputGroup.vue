<script setup>
import { Field, ErrorMessage } from 'vee-validate';
import { ref } from 'vue';


const props = defineProps({
    fieldName: String,
    labelText: String,
    iconClass: String,
    showforgetButton:true
});
const showPass=ref('si-eye-r')
const handleShowPass=()=>{
   
    showPass.value=showPass.value==='si-eye-r'?'si-eye-slash-r':'si-eye-r'
}


</script>

<template>
    <div class="input auth-field lg">
        <i v-if="iconClass" class="icon" :class="iconClass"></i>
      <template v-if="fieldName==='password'">
        <i  @click="handleShowPass" class="icon pass-icon  fs-20" :class="showPass"></i>
        <Field  :name="fieldName" :type="showPass==='si-eye-r'?'password':'text'"  class="ltr en-number" />
      </template>
        <Field v-else :name="fieldName"  class="ltr en-number" />
        <label class="field-label">{{ labelText }}</label>
        <a v-if="showforgetButton" className="btn boarder-right-btn px-4">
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

    }
}
</style>
