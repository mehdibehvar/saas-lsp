<script setup>
import { ref, defineProps, defineComponent, computed } from 'vue';
import SeoContent from './SeoContent.vue';
import HooksContent from './HooksContent.vue';
import GalleryContnet from './GalleryContnet.vue';
import AttachmentContent from './AttachmentContent.vue';

defineComponent({
  components: {
    SeoContent,
    HooksContent,
    AttachmentContent,
    GalleryContnet,
  },
});
const props = defineProps({
  disableTabs: Array,
  apiKey: String,
  galleryEntityId: String,
  galleryEntityType: String,
  contentEntityId: String,
  contentEntityType: String,
});
const tabs = ref([
  { name: 'سئو', icon: 'si-google', id: 1 },
  { name: 'قلاب', icon: 'si-anchor', id: 2 },
  { name: 'پیوست', icon: 'si-cloud-upload-r', id: 3 },
  { name: 'گالری', icon: 'si-image-check', id: 4 },
]);
const activeTabs = computed(() => {
  return tabs.value.filter((tab, index) => !props.disableTabs.includes(tab.id));
});
const currentTab = ref(activeTabs.value[0].id);

const selectTab = (tab) => {
  currentTab.value = tab.id;
};
</script>
<template>
  <section>
    <div class="header card-info p-0 top-0">
      <a
        class="item"
        v-for="(tab, index) in activeTabs"
        :key="index"
        @click="selectTab(tab)"
        :class="[currentTab == tab.id ? 'active' : '']"
      >
        <i class="icon" :class="tab.icon"></i>
        <div class="text">
          <span class="title">{{ tab.name }}</span>
        </div>
      </a>
    </div>
    <div
      class="tab-content padding-x"
      :class="[currentTab == 1 ? 'active' : '']"
    >
      <SeoContent />
    </div>
    <div
      class="tab-content padding-x"
      :class="[currentTab == 2 ? 'active' : '']"
    >
      <HooksContent />
    </div>
    <div
      class="tab-content padding-x"
      :class="[currentTab == 3 ? 'active' : '']"
    >
      <AttachmentContent
        :api-key="props.apiKey"
        :contentEntityType="props.contentEntityType"
        :contentEntityId="props.contentEntityId"
      />
    </div>
    <div
      class="content tab-content padding-x"
      :class="[currentTab == 4 ? 'active' : '']"
    >
      <GalleryContnet
        :api-key="props.apiKey"
        :galleryEntityType="props.galleryEntityType"
        :galleryEntityId="props.galleryEntityId"
      />
    </div>
  </section>
</template>
<style scoped lang="scss">
.p-dialog {
  .p-dialog-footer {
    display: flex;
    justify-content: space-between;
  }

  .p-dialog-content {
    display: flex;
    align-items: center;
    padding-right: 10px !important;
  }
}
</style>
