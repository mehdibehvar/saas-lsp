<template>
  <div class="modal stable" id="modal" v-if="showModal">
    <div class="card ajax-form">
      <div class="header text-primary">
        <i class="icon" :class="action.icon"></i>
        <span class="truncate">
          {{ action.to_persian }} {{ type.to_persian }}
          <!--          <span class="text-secondary">{{ element.to_persian }}</span>-->
        </span>
        <i class="close si-cross-r" @click.stop="hide"></i>
      </div>
      <div>
        <div class="input-group">
          <label>عنوان {{ type.to_persian }}</label>
          <input type="text" name="title" v-model="element.title"/>
        </div>
        <div class="editor-box">
          <VueCkeditor
              v-if="element.id"
              :entity-id="String(element.id)"
              entity-type="lms_product_items"
              :description="element.description"
              @update:description="updateDescription"
          />
          <VueCkeditor
              v-else
              :unique-id="uniqueId"
              entity-type="lms_product_items"
              :description="element.description"
              @update:description="updateDescription"
          />
        </div>
        <label v-if="type.name === ProductItemType.Video.name">
          <input
              :true-value="1"
              :false-value="0"
              type="checkbox"
              class="switch"
              v-model="element.is_demo"
          />
          نمایش به صورت دمو و رایگان
        </label>
      </div>
      <div class="footer">
        <button @click="handle" class="btn-primary px-5 me-auto">ذخیره</button>
      </div>
    </div>
  </div>
</template>

<script>
import VueCkeditor from '../../../../../../components/vue/common/VueCkeditor.vue';
import {ProductItemType} from "../../util";

export default {
  components: {
    VueCkeditor,
  },
  props: {
    uniqueId: String,
  },
  data() {
    return {
      showModal: false,
      action: null,
      type: null,
      order: null,
      element: {
        title: '',
        description: '',
        is_demo: 0,
      },
    };
  },
  computed: {
    ProductItemType() {
      return ProductItemType
    }
  },
  methods: {
    handle() {
      this.$emit('handle', this.action, this.type, this.order, this.element);
    },
    show() {
      let modal = $('#modal');
      if (modal.hasClass('show')) {
        modal.removeClass('show');
      }
      modal.addClass('show');
      modal.show();
    },
    hide() {
      let modal = $('#modal');
      modal.hide();
      this.showModal = false;
      this.assignElement()
    },
    async render(action, type, order, element) {
      this.showModal = true;
      this.init(action, type, order, element)
      await this.$nextTick();
      this.show();
    },
    init(action, type, order, element) {
      this.action = action;
      this.type = type;
      this.order = order;
      this.assignElement(element)
    },
    assignElement(element) {
      if (!element) {
        this.element = {
          title: '',
          description: '',
          is_demo: 0,
        };
        return
      }
      this.element = element;
    },
    updateDescription(newDescription) {
      this.element.description = newDescription;
    },
  },
};
</script>

<style scoped>
.editor-box {
  direction: ltr;
}

:deep(.ck-editor__editable_inline) {
  min-height: 200px;
}
</style>
