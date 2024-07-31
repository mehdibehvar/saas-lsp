<script setup>
import InputText from 'primevue/inputtext';
import {  ref } from 'vue';
import { put } from '@assets/js/app/utilities/httpClient/httpClient';
import { useToast } from 'vue-toastification';
import { uploadApi } from '@assets/js/app/utilities/apiPath';
const props = defineProps({
    currentTitle: String,
    showModal:Boolean,
    currentId:String,
})
const title = ref(props.currentTitle);
const formButton = ref(null);
const emit = defineEmits(["close","updateListTitle"]);
const vtoast = useToast();
const handleChangeMediaTitle = async () => {
  const data = {
      title:title.value
  };
  const mediaId = props.currentId
  try {
    formButton.value.classList.toggle('spinner-left');
    // `/admin/v3/core/media/update/${mediaId}`
      const response = await put(uploadApi('core.media.api.admin.v3.media.update',{ uuid:mediaId}), data);
      if (response.status) {
        emit("updateListTitle",response.result)
          vtoast.success("عنوان تغییر کرد");
          formButton.value.classList.toggle('spinner-left');
         emit('close');
      } else {
          vtoast.error(response.message.text);
          formButton.value.classList.toggle('spinner-left');
      }

  } catch (error) {
      console.log(error);
  }
}

</script>
<template>
    <form @click="emit('close')" class="modal sm" :style="{ display: showModal?'flex':'none' }">
        <div class="card mb-0" @click.stop>
            <div class="header justify-content-between">
                <div class="content-header">ویرایش آیتم</div>
                <i class="si-cross-r" @click="emit('close')"></i>
            </div>
            <div class="flex flex-column gap-2">
                <label for="title">عنوان</label>
                <InputText id="title" v-model="title"  aria-describedby="title-help" />
                <small id="title-help">عنوان جدید فایل را وارد کنید.</small>
            </div>
            <div class="footer ms-auto">
                <button ref="formButton" @click="handleChangeMediaTitle" type="button" class="btn btn-outline-success">ذخیره</button>
            </div>
        </div>
    </form>
</template>