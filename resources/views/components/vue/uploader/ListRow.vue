<script setup>
import { defineComponent, onMounted, ref, watch } from 'vue';
import Loading from 'vue-loading-overlay';
import AttachmentListThumb from './AttachmentListThumb.vue';
import DynamicDialog from 'primevue/dynamicdialog';
import ChangeTitleModal from './ChangeTitleModal.vue';
import useAttachmentManagement from './useAttachmentManagement';

defineComponent({
  componenets: {
    Loading,
    DynamicDialog,
  },
});
const props = defineProps({
  attachments: Array,
  userInterface: String,
  isLoading: Boolean,
  rowStatusText: String,
  currentIdLoading: Array,
  entityId: String,
  entityType: String,
  uniqueId: String,
  collectionName: String,
});

const showModal = ref(false);
const currentTitle = ref('');
const currentItem = ref(null);
const selectedMainId = ref('');

const emit = defineEmits([
  'deleteSingleAttachment',
  'updateSingleAttachment',
  'updateListTitle',
  'handleSetIsMain',
]);
const handleDeleteItem = (id) => {
  emit('deleteSingleAttachment', id);
};
const handleChangeMediaStatus = (item) => {
  emit('updateSingleAttachment', item);
};
const handleSetIsMain = (item) => {
  selectedMainId.value = item.id;
  emit('handleSetIsMain', item);
};
const handleUpdateListTitle = (item) => {
  emit('updateListTitle', item);
};
const openChangeTitleModal = (item) => {
  currentTitle.value = item.title ? item.title : item.original_name;
  showModal.value = true;
  currentItem.value = item;
};
const handleClose = () => {
  showModal.value = false;
  currentTitle.value = '';
};
const initializeSelectedMainId = () => {
  const mainItem = props.attachments.find(
    (item) => item.key_name === 'is_main',
  );
  if (mainItem) {
    selectedMainId.value = mainItem.id;
  }
};

onMounted(() => {
  initializeSelectedMainId();
});
watch(props.attachments, (newValue, oldValue) => {
  console.log('uploadedFile changed from', oldValue, 'to', newValue);
});
</script>
<template>
  <div>
    <Loading
      v-if="isLoading"
      :active="true"
      :can-cancel="false"
      class="d-flex justify-content-center p-2"
      :is-full-page="false"
      :backgroundColor="'var(--primary-50)'"
      :color="'#1a77f3'"
    />
    <template v-else>
      <div v-if="userInterface === 'default'" class="mt-4 overflow-x-scroll">
        <div class="list-row head">
          <div class="content align-items-center">
            <div class="list-col flex-grow-1">
              <span class="title">مدیا</span>
            </div>
            <div class="list-col align-items-center sm">
              <span class="title">حجم</span>
            </div>
            <div v-if="rowStatusText" class="list-col align-items-center sm">
              <span class="title">{{ rowStatusText }}</span>
            </div>
          </div>
        </div>
        <div class="list-row gallery-list type-text hover-action">
          <div class="content" v-for="item in attachments" :key="item.id">
            <div
              v-if="currentIdLoading.includes(item.id)"
              class="thumb-loading"
            >
              <Loading
                :active="true"
                :width="40"
                :height="40"
                :can-cancel="false"
                class="d-flex justify-content-center p-2"
                :is-full-page="false"
                :backgroundColor="'var(--primary-50)'"
                :color="'#1a77f3'"
              />
            </div>
            <template v-else>
              <AttachmentListThumb
                :attachment="item"
                className="list-row-image"
              />
            </template>
            <div class="list-col flex-grow-1 me-2">
              <span title="(۲۰ اسفند ۱۴۰۲)">{{
                item.title ? item.title : item.original_name
              }}</span>
              <div class="options ha-show">
                <span
                  class="text-danger-dark"
                  type="button"
                  @click="handleDeleteItem(item.id)"
                  >پاک کردن</span
                >
                <span
                  class="text-danger-dark"
                  type="button"
                  @click="openChangeTitleModal(item)"
                  >ویرایش</span
                >
                <a :href="item.url" target="_blank">نمایش</a>
              </div>
            </div>
            <div class="list-col sm align-items-center">
              <span class="subtitle ltr"> {{ item.size }}</span>
            </div>
            <div v-if="rowStatusText" class="list-col align-items-end">
              <label class="title cursor-pointer">
                <input
                  :checked="item.status === 'active' ? true : false"
                  @change="() => handleChangeMediaStatus(item)"
                  type="checkbox"
                  class="switch me-2"
                />
              </label>
            </div>
          </div>
        </div>
      </div>
      <div v-if="userInterface === 'gallery'" class="mt-4 overflow-x-scroll">
        <div
          v-for="item in attachments"
          :key="item.id"
          class="list-row border-radius-base hover-action mb-1"
        >
          <div class="content">
            <div class="scrollable">
              <div
                v-if="currentIdLoading.includes(item.id)"
                class="thumb-loading"
              >
                <Loading
                  :active="true"
                  :width="40"
                  :height="40"
                  :can-cancel="false"
                  class="d-flex justify-content-center p-2"
                  :is-full-page="false"
                  :backgroundColor="'var(--primary-50)'"
                  :color="'#1a77f3'"
                />
              </div>
              <template v-else>
                <AttachmentListThumb
                  :attachment="item"
                  className="list-row-image"
                />
              </template>
              <div class="list-col flex-grow-1 me-2">
                <span title="(۲۰ اسفند ۱۴۰۲)">{{
                  item.title ? item.title : item.original_name
                }}</span>
                <span class="subtitle ltr me-auto"> {{ item.size }}</span>
              </div>
            </div>
            <div class="d-flex align-items-center gap-4">
              <label class="title cursor-pointer">
                <input
                  type="radio"
                  name="mainPicture"
                  :checked="item.id === selectedMainId ? 'checked' : null"
                  :value="item.id"
                  v-model="selectedMainId"
                  @change="handleSetIsMain(item)"
                  class="switch mt-0"
                />
              </label>
              <button
                class="icon si-trash text-danger"
                type="button"
                @click="handleDeleteItem(item.id)"
              ></button>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
  <ChangeTitleModal
    v-if="showModal"
    @updateListTitle="handleUpdateListTitle"
    @close="handleClose"
    :showModal="showModal"
    :currentId="currentItem.id"
    :currentTitle="currentTitle"
  />
</template>
