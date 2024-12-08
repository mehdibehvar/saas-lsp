<script setup>
import { ref, defineProps, defineEmits, onBeforeMount, watch } from 'vue';
import {
  editor,
  editorConfig,
  textEditorConfig,
} from '@assets/js/plugins/ckeditor/init-ckeditor';
import { vueCKEditorUploadAdapterPlugin } from '../../../../assets/js/plugins/ckeditor/uploader-adapter';

const props = defineProps({
  editorType: String,
  entityId: String,
  entityType: String,
  uniqueId: String,
  placeholder: String,
  className: String,
  name: String,
  description: {
    default: null,
  },
});

const emit = defineEmits(['update:description']);

// Local state
const fields = ref({
  title: '',
  description: props.description ?? '',
  type: 1,
});
const fullEditorConfig = ref(editorConfig);
const vueEditor = ref(editor);

// Lifecycle hook
onBeforeMount(() => {
  if (props.uniqueId) {
    fullEditorConfig.value = {
      ...editorConfig,
      extraPlugins: [vueCKEditorUploadAdapterPlugin],
      fileUploadAdapter: {
        ...editorConfig.fileUploadAdapter,
        unique_id: props.uniqueId,
      },
    };
  } else if (props.entityId) {
    fullEditorConfig.value = {
      ...editorConfig,
      extraPlugins: [vueCKEditorUploadAdapterPlugin],
      fileUploadAdapter: {
        ...editorConfig.fileUploadAdapter,
        entity_id: props.entityId,
        entity_type: props.entityType,
      },
    };
  } else {
    throw Error('form data not valid');
  }
});

// Watch for changes in fields.description and emit an update event
watch(
  () => fields.value.description,
  (newValue) => {
    emit('update:description', newValue);
  },
);
</script>

<template>
  <ckeditor
    v-if="editorType === 'mini'"
    :class="props.className"
    dir="rtl"
    :editor="vueEditor"
    v-model="fields.description"
    :config="textEditorConfig"
    :placeholder="placeholder"
  ></ckeditor>
  <ckeditor
    v-else
    :class="props.className"
    dir="rtl"
    :editor="vueEditor"
    v-model="fields.description"
    :config="fullEditorConfig"
    :placeholder="placeholder"
  ></ckeditor>
  <textarea :name="name" v-model="fields.description" class="d-none"></textarea>
</template>
<style  lang="scss">
.ck-editor .ck-editor__main .ck-content {
    min-height: 300px!important;
}
</style>
