<template>
  <ConfirmDialog :accept-label="'Custom Yes'" :reject-label="'Custom No'" />
  <v-loading
    v-model:active="isLoading"
    :can-cancel="false"
    :is-full-page="true"
    :background-color="'#fff'"
    :color="'#1a77f3'"
  />
  <section class="xl mx-auto mt-4">
    <div class="header row">
      <div class="col-xl-6 col-lg-12 d-inline-flex">
        <div
          class="list-separator sm overflow-x-scroll flex-grow-1 flex-nowrap"
        >
          <span>
            <i class="si-align-left-r"></i>
            {{ fields.stats.chapters_count }} سرفصل
          </span>
          <span>
            <i class="si-play"></i>
            {{ fields.stats.videos_count }} ویدیو
          </span>
          <span>
            <i class="si-checkbox-square"></i>
            {{ fields.stats.quiz_count }} آزمون
          </span>
          <span>
            <i class="si-code-r"></i>
            {{ fields.stats.katas_count }} کاتا
          </span>
        </div>
      </div>
      <div class="col-xl-2 col-sm-4">
        <a
          :href="
            fields.product_slug
              ? route('course.start', { product: fields.product_slug })
              : '#'
          "
          class="btn-primary sm w-100"
        >
          <i class="si-tv-r"></i>
          مشاهده دوره
        </a>
      </div>
      <div class="col-xl-2 col-sm-4 col-6">
        <a @click="showModal('heading')" class="btn sm w-100">
          <i class="si-list-unordered-3"></i>
          افزودن سرتیتر
        </a>
      </div>
      <div class="col-xl-2 col-sm-4 col-6">
        <a @click="showModal('chapter')" class="btn sm w-100">
          <i class="si-playlist-plus"></i>
          افزودن سرفصل
        </a>
      </div>
    </div>
    <div class="content">
      <draggable
        :list="fields.items"
        item-key="id"
        filter=".ignore"
        handle=".handle"
        tag="div"
        :component-data="{ as: 'transition-group' }"
        group="wrapperItems"
        @sort="sort($event, 'headings')"
      >
        <template #item="{ element: wrapperItem, index: wrapperIndex }">
          <div>
            <template v-if="wrapperItem.type == fields.items_type['Heading']">
              <div class="list-row cu-pointer">
                <div class="content overflow-x-scroll">
                  <i class="icon sm si-arrows-move-2-r handle"></i>
                  <input
                    @change="toggle(wrapperItem, fields.items)"
                    :checked="wrapperItem.is_published"
                    type="checkbox"
                    class="switch ms-2 ms-sm-4 me-sm-2"
                  />
                  <span class="title lg text-secondary-15">{{
                    wrapperItem.title
                  }}</span>
                  <a
                    @click="edit('heading', wrapperItem, wrapperIndex)"
                    class="row-icon btn-circle sm si-edit-3 me-auto"
                  ></a>
                  <a
                    @click="remove('wrapperItem', wrapperItem, wrapperIndex)"
                    class="row-icon btn-circle sm si-trash-2"
                  ></a>
                </div>
              </div>
            </template>
            <template v-else>
              <div
                class="list-row cu-pointer"
                :class="{ active: currentChapterIndex === wrapperItem.id }"
              >
                <div
                  @click="openChapterBox(wrapperItem)"
                  class="content overflow-x-scroll"
                >
                  <i class="icon sm si-arrows-move-2-r handle"></i>
                  <input
                    @change="toggle($event, wrapperItem, fields.items)"
                    :checked="wrapperItem.is_published"
                    type="checkbox"
                    class="switch ms-2 ms-sm-4 me-sm-2"
                  />
                  <span class="title lg">{{ wrapperItem.title }}</span>
                  <a
                    @click="edit('chapter', wrapperItem, wrapperIndex)"
                    class="row-icon btn-circle sm si-edit-3 si-edit-3 me-auto"
                  ></a>
                  <a
                    @click="remove('chapter', wrapperItem, wrapperIndex)"
                    class="row-icon btn-circle sm si-edit-3 si-trash-2"
                  ></a>
                </div>
                <div
                  class="footer"
                  :class="{ active: currentChapterIndex === wrapperItem.id }"
                >
                  <div class="card-inline padding-0">
                    <table class="flex-align-item-center item-padding">
                      <draggable
                        @sort="sort($event, 'items', wrapperIndex)"
                        :list="wrapperItem.items"
                        item-key="id"
                        filter=".ignore"
                        handle=".handle"
                        tag="tbody"
                        group="items"
                      >
                        <template #item="{ element: item, index: itemIndex }">
                          <tr>
                            <td class="hover-action position-relative">
                              <div
                                :class="[
                                  'align-items-center gap-3 border-radius-base p-2 d-none d-md-flex',
                                  item.is_published
                                    ? 'bg-primary-7'
                                    : 'bg-secondary-5',
                                ]"
                              >
                                <i
                                  class="handle icon sm si-arrows-move-2-r text-secondary-70 hoverable"
                                ></i>
                                <input
                                  @change="toggle($event, item, fields.items)"
                                  :checked="item.is_published"
                                  type="checkbox"
                                  class="switch"
                                />
                                <template v-if="item.is_published">
                                  <i
                                    class="icon sm si-clock text-primary text-secondary-70 cu-not-allowed"
                                    :title="'منتشر شده در ' + item.published_at"
                                  ></i>
                                </template>
                                <template v-else>
                                  <div class="d-flex">
                                    <date-picker
                                      v-model="item.scheduled_for"
                                      format="YYYY-MM-DD HH:mm:00"
                                      display-format="jYYYY-jMM-jDD HH:mm"
                                      :custom-input="'.custom-input' + item.id"
                                      @change="scheduledItem(item)"
                                      type="datetime"
                                    />
                                    <i
                                      class="icon sm si-clock text-primary"
                                      :class="['custom-input' + item.id]"
                                    ></i>
                                  </div>
                                </template>
                              </div>

                              <div class="d-flex flex-column gap-2 align-items-start">
                                <div
                                  :class="[
                                    'd-flex align-items-center gap-3 border-radius-base p-2 d-md-none',
                                    item.is_published
                                      ? 'bg-primary-7'
                                      : 'bg-secondary-5',
                                  ]"
                                >
                                  <i
                                    class="handle icon sm si-arrows-move-2-r text-secondary-70 hoverable"
                                  ></i>
                                  <input
                                    @change="toggle($event, item, fields.items)"
                                    :checked="item.is_published"
                                    type="checkbox"
                                    class="switch"
                                  />
                                  <template v-if="item.is_published">
                                    <i
                                      class="icon sm si-clock text-primary text-secondary-70 cu-not-allowed"
                                      :title="
                                        'منتشر شده در ' + item.published_at
                                      "
                                    ></i>
                                  </template>
                                  <template v-else>
                                    <div class="d-flex">
                                      <date-picker
                                        v-model="item.scheduled_for"
                                        format="YYYY-MM-DD HH:mm:00"
                                        display-format="jYYYY-jMM-jDD HH:mm"
                                        :custom-input="
                                          '.custom-input' + item.id
                                        "
                                        @change="scheduledItem(item)"
                                        type="datetime"
                                      />
                                      <i
                                        class="icon sm si-clock text-primary"
                                        :class="['custom-input' + item.id]"
                                      ></i>
                                    </div>
                                  </template>
                                </div>
                                <div class="d-flex align-items-start align-items-md-center gap-2">
                                  <i
                                    class="icon sm si-play-circle me-md-3 position-relative--md top-pos-9"
                                    v-if="item.type == 2"
                                  ></i>
                                  <i
                                    class="icon sm si-mic me-md-3 position-relative--md top-pos-9"
                                    v-else-if="item.type == 3"
                                  ></i>
                                  <i
                                    class="icon sm si-note-text me-md-3 position-relative--md top-pos-9"
                                    v-else-if="item.type == 4"
                                  ></i>
                                  <i
                                    class="icon sm si-list-unordered-3 me-md-3 position-relative--md top-pos-9"
                                    v-else-if="item.type == 5"
                                  ></i>
                                  <i
                                    class="icon sm si-comment-2-question me-md-3 position-relative--md top-pos-9"
                                    v-else-if="item.type == 7"
                                  ></i>
                                  <i
                                    class="icon sm si-calendar-event me-md-3 position-relative--md top-pos-9"
                                    v-else-if="item.type == 14"
                                  ></i>
                                  <span class="fw-600 ps-5">{{
                                    item.title
                                  }}</span>
                                </div>
                              </div>
                              <div class="absolute-over-tr">
                                <a
                                  @click="openQuestionItem(item)"
                                  class="btn-square btn-light-secondary xs ha-show d-none-to-flex w-fit d-none d-lg-flex"
                                >
                                  <i class="si-question"></i>
                                  <span class="d-none d-lg-inline-flex"
                                    >سوالات</span
                                  >
                                </a>
                                <a
                                  @click="openAnswersheetItem(item)"
                                  v-if="
                                    item.type === fields.items_type['Kata'] ||
                                    item.type === fields.items_type['Quiz']
                                  "
                                  class="btn-square btn-light-secondary xs ha-show d-none-to-flex w-fit d-none d-lg-flex"
                                >
                                  <i class="si-book-queue"></i>
                                  <span class="d-none d-lg-inline-flex"
                                    >پاسخ‌نامه‌ها</span
                                  >
                                </a>
                                <a
                                  @click="showModalAttachment(item)"
                                  class="btn-square btn-light-secondary xs ha-show d-none-to-flex w-fit d-none d-lg-flex"
                                >
                                  <i class="si-export-r"></i>
                                  <span class="d-none d-lg-inline-flex"
                                    >آپلود</span
                                  >
                                </a>
                                <a
                                  @click="
                                    edit('item', item, wrapperIndex, itemIndex)
                                  "
                                  class="ha-show d-none-to-flex btn-square btn-light-secondary xs si-edit-3 d-none d-lg-flex"
                                ></a>
                                <a
                                  @click="
                                    remove(
                                      'item',
                                      item,
                                      wrapperIndex,
                                      itemIndex,
                                    )
                                  "
                                  class="ha-show d-none-to-flex btn-square btn-light-secondary xs si-trash-2 d-none d-lg-flex"
                                ></a>
                                <template
                                  v-if="
                                    item.attachments_count !== undefined &&
                                    Object.keys(item.attachments_count).length >
                                      0
                                  "
                                >
                                  <span
                                    v-if="
                                      item.attachments_count.video !== undefined
                                    "
                                    class="badge-success sm ha-d-none d-none d-lg-flex"
                                  >
                                    {{ item.attachments_count.video }}
                                    <i class="si-play-circle"></i>
                                  </span>
                                  <span
                                    v-if="
                                      item.attachments_count.audios !==
                                      undefined
                                    "
                                    class="badge-success sm ha-d-none d-none d-lg-flex"
                                  >
                                    {{ item.attachments_count.audios }}
                                    <i class="si-fast-forward"></i>
                                  </span>
                                  <span
                                    v-if="
                                      item.attachments_count.attachments !==
                                      undefined
                                    "
                                    class="badge-success sm ha-d-none d-none d-lg-flex"
                                  >
                                    {{ item.attachments_count.attachments }}
                                    <i class="si-paperclip-2-r"></i>
                                  </span>
                                  <span
                                    v-if="
                                      item.attachments_count.ANSWER !==
                                      undefined
                                    "
                                    class="badge-success sm ha-d-none d-none d-lg-flex"
                                  >
                                    {{ item.attachments_count.ANSWER }}
                                    <i class="si-book-open"></i>
                                  </span>
                                </template>
                                <a
                                  :href="item.watch_item_link"
                                  target="_blank"
                                  class="ha-show d-none-to-flex btn-square btn-light-secondary xs si-eye d-none d-lg-flex"
                                ></a>
                                <div
                                  class="dropdown left border-radius-50 d-flex d-lg-none"
                                >
                                  <button
                                    class="btn-square btn-light-secondary xs si-more-vert"
                                  ></button>
                                  <div class="menu">
                                    <div
                                      class="d-flex flex-column align-items-stretch gap-2"
                                    >
                                      <template
                                        v-if="
                                          item.attachments_count !==
                                            undefined &&
                                          Object.keys(item.attachments_count)
                                            .length > 0
                                        "
                                      >
                                        <span
                                          v-if="
                                            item.attachments_count.video !==
                                            undefined
                                          "
                                          class="badge-success sm ps-3"
                                        >
                                          <i
                                            class="si-play-circle text-white"
                                          ></i>
                                          {{ item.attachments_count.video }}
                                          ویدیو
                                        </span>
                                        <span
                                          v-if="
                                            item.attachments_count.audios !==
                                            undefined
                                          "
                                          class="badge-success sm ps-3"
                                        >
                                          <i
                                            class="si-fast-forward text-white"
                                          ></i>
                                          {{ item.attachments_count.audios }}
                                          فایل صوتی
                                        </span>
                                        <span
                                          v-if="
                                            item.attachments_count
                                              .attachments !== undefined
                                          "
                                          class="badge-success sm ps-3"
                                        >
                                          <i
                                            class="si-paperclip-2-r text-white"
                                          ></i>
                                          {{
                                            item.attachments_count.attachments
                                          }}
                                          پیوست
                                        </span>
                                        <span
                                          v-if="
                                            item.attachments_count.ANSWER !==
                                            undefined
                                          "
                                          class="badge-success sm ps-3"
                                        >
                                          <i
                                            class="si-book-open text-white"
                                          ></i>
                                          {{ item.attachments_count.ANSWER }}
                                          پاسخ‌نامه
                                        </span>
                                      </template>
                                    </div>
                                    <a
                                      @click="openQuestionItem(item)"
                                      class="sm"
                                    >
                                      <i class="sm si-question"></i>
                                      سوالات
                                    </a>
                                    <a
                                      @click="openAnswersheetItem(item)"
                                      v-if="
                                        item.type ===
                                          fields.items_type['Kata'] ||
                                        item.type === fields.items_type['Quiz']
                                      "
                                      class="sm"
                                    >
                                      <i class="sm si-book-queue"></i>
                                      پاسخ‌نامه‌ها
                                    </a>
                                    <a
                                      @click="showModalAttachment(item)"
                                      class="sm"
                                    >
                                      <i class="sm si-export-r"></i>
                                      آپلود
                                    </a>
                                    <a
                                      @click="
                                        edit(
                                          'item',
                                          item,
                                          wrapperIndex,
                                          itemIndex,
                                        )
                                      "
                                      class="sm"
                                    >
                                      <i class="sm si-edit-3"></i>
                                      ویرایش آیتم
                                    </a>
                                    <a
                                      @click="
                                        remove(
                                          'item',
                                          item,
                                          wrapperIndex,
                                          itemIndex,
                                        )
                                      "
                                      class="sm"
                                    >
                                      <i class="sm si-trash-2"></i>
                                      حذف آیتم
                                    </a>
                                    <a :href="item.watch_item_link" class="sm">
                                      <i class="si-eye sm"></i>
                                      مشاهده
                                    </a>
                                  </div>
                                </div>
                              </div>
                            </td>
                          </tr>
                        </template>
                      </draggable>
                    </table>
                    <div class="item-save-form input-group m-4 mt-0">
                      <select v-model="item.type" name="type" class="max-w-fit">
                        <option value="" disabled selected>
                          نوع جلسه را انتخاب کنید
                        </option>
                        <template
                          v-for="(
                            value, type, index
                          ) in fields.items_type_in_persian"
                        >
                          <option :value="value">افزودن {{ type }}</option>
                        </template>
                      </select>
                      <input
                        @keyup.enter="storeItem(wrapperItem.id, wrapperIndex)"
                        type="text"
                        v-model="item.title"
                        placeholder="یک عنوان گویا بین ۱۰ تا ۱۰۰ حرف برای جلسه بنویسید..."
                      />
                      <date-picker
                        v-if="item.type == 14"
                        v-model="eventAt"
                        format="YYYY-MM-DD HH:mm:00"
                        display-format="jYYYY-jMM-jDD HH:mm"
                        type="datetime"
                        placeholder="تاریخ برگزاری"
                      />
                      <button
                        class="icon si-plus-r"
                        @click="storeItem(wrapperItem.id, wrapperIndex)"
                      ></button>
                    </div>
                  </div>
                </div>
              </div>
            </template>
          </div>
        </template>
      </draggable>
      <div class="container">
        <div class="row mt-4 px-0 px-md-4">
          <div
            class="col-12 d-flex flex-wrap flex-row-reverse align-items-center gap-base"
          >
            <a @click="showModal('chapter')" class="btn sm flex-1--lg">
              <i class="si-playlist-plus icon"></i>
              افزودن سرفصل
            </a>
            <a @click="showModal('heading')" class="btn sm flex-1--lg">
              <i class="si-list-unordered-3 icon"></i>
              افزودن سرتیتر
            </a>
            <button @click="showModal('kata')" class="btn-secondary sm flex-1--lg flex-inherit--sm w-100 w-sm-fit">
              <i class="si-tv-r icon"></i>
              ارزیابی چند مرحله‌ای
            </button>
          </div>
          <div class="col-12 d-flex align-items-center mt-4">
            <div class="card" style="background: var(--primary-5)">
              <span class="header" style="background: var(--primary-3)"
                >افزودن سرفصل از دوره های دیگر</span
              >
              <div>
                <div class="row align-items-end">
                  <div class="col-md-8">
                    <AutoComplete
                      class=""
                      option-label="title"
                      v-model="importedChapters.selected"
                      multiple
                      placeholder="جستجو در سرفصل ها"
                      :suggestions="importedChapters.chapters"
                      @complete="searchChapters"
                      emptySearchMessage="سرفصلی یافت نشد ..."
                    />
                  </div>
                  <div class="col-md-4">
                    <button class="btn-primary w-100" @click="importChapters()">
                      افزودن سرفصل ها به دوره
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <cp-heading-modal :productId="productId" ref="heading-modal" />
  <cp-chapter-modal :productId="productId" ref="chapter-modal" />
  <cp-attachment-modal
    v-if="showAttachModal"
    @update:show="showAttachModal = $event"
    :field="modalData"
    :uploadTypes="fields.upload_types"
    ref="attachment-modal"
  />
  <cp-item-modal :productId="productId" ref="item-modal" />
  <cp-kata-modal :productId="productId" ref="kata-modal" />
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import headingModal from './components/editor/heading-modal.vue';
import chapterModal from './components/editor/chapter-modal.vue';
import attachmentModal from './components/editor/attachment-modal.vue';
import kataModal from './components/editor/kata-modal.vue';
import itemModal from './components/editor/item-modal.vue';
import DatePicker from 'vue3-persian-datetime-picker';
import ConfirmDialog from 'primevue/confirmdialog';
import draggable from 'vuedraggable';
import AutoComplete from 'primevue/autocomplete';
import { route } from 'ziggy-js';

export default {
  components: {
    'v-loading': Loading,
    'cp-heading-modal': headingModal,
    'cp-chapter-modal': chapterModal,
    'cp-attachment-modal': attachmentModal,
    'cp-item-modal': itemModal,
    'cp-kata-modal': kataModal,
    DatePicker,
    draggable,
    ConfirmDialog,
    AutoComplete,
  },
  props: {
    productId: String,
  },
  data() {
    return {
      authToken: '',
      isLoading: false,
      currentChapterIndex: null,
      importedChapters: {
        selected: [],
        chapters: [],
      },
      item: {
        title: '',
        type: '',
      },
      fields: {
        product_slug: null,
        items: [],
        storage_api_key: '',
        stats: {
          headings_count: 0,
          chapters_count: 0,
          items_count: 0,
          katas_count: 0,
          quiz_count: 0,
          webinars_count: 0,
          videos_count: 0,
        },
        items_type: [],
        must_be_listed_item_types: [],
        items_type_in_persian: [],
        upload_types: [],
        assessment_types: [],
        assessment: {
          final_assessment_exists: 0,
        },
      },
      eventAt: null,
      showAttachModal: false,
      modalData: null,
    };
  },
  mounted() {
    let self = this;
    let productId = this.$props.productId;
    self.isLoading = true;
    self.authToken = this.$cookies.get('token');
    axios
      .get(`/api/v1/lms/product/${productId}/rich`, {
        headers: {
          Authorization: `Bearer ${self.authToken}`,
        },
      })
      .then(
        (res) => {
          self.isLoading = false;
          self.fields = res.data.data;
          self.item.type = 2; // Video Type
        },
        (res) => {
          self.isLoading = false;
          this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        },
      );
  },
  methods: {
    route,
    showModal(refName) {
      this.$refs[refName + '-modal'].forceRender();
      this.$refs[refName + '-modal'].show();
    },
    showModalAttachment(item) {
      this.showAttachModal = true;
      this.modalData = item;
      // this.$refs['attachment-modal'].forceRender();
      // this.$refs['attachment-modal'].assignEditFields(item);
    },
    edit(refName, item, wrapperIndex, itemIndex = null) {
      this.$refs[refName + '-modal'].forceRender();
      this.$refs[refName + '-modal'].assignEditFields(
        item,
        wrapperIndex,
        itemIndex,
      );
    },
    remove(type, item, wrapperIndex = null, itemIndex = null) {
      let self = this;
      this.$confirm.require({
        message: 'آیا از حذف این آیتم مطمئنید ؟',
        header: 'تاییدیه حذف',
        acceptLabel: 'بلی',
        rejectLabel: 'نه',
        accept: () => {
          self.isLoading = true;
          axios
            .delete(`/api/v1/lms/product-item/${item.id}/delete`, {
              data: {
                confirmation_text: 'imsure',
              },
              headers: {
                Authorization: `Bearer ${self.authToken}`,
              },
            })
            .then(
              (res) => {
                self.isLoading = false;
                switch (type) {
                  case 'wrapperItem':
                    self.fields.items.splice(wrapperIndex, 1);
                    self.fields.stats.headings_count--;
                    break;
                  case 'chapter':
                    self.fields.items.splice(wrapperIndex, 1);
                    break;
                  case 'item':
                    self.fields.items[wrapperIndex].items.splice(itemIndex, 1);
                    self.fields.stats = res.data.data.stats;
                    break;
                }
              },
              (res) => {
                self.isLoading = false;
                this.toast.error(
                  res.response.data.message ?? 'خطایی رخ داده است',
                );
              },
            );
        },
      });
    },
    toggle(event, item, items) {
      let self = this;
      let checked = event.target.checked;
      axios
        .put(
          `/api/v1/lms/product-item/${item.id}/toggle`,
          {},
          {
            headers: {
              Authorization: `Bearer ${self.authToken}`,
            },
          },
        )
        .then(
          (res) => {
            this.toggleObject(item, items, checked);

            this.toast.success(res.data.message);
          },
          (res) => {
            event.target.checked = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
          },
        );
    },
    sort(evt, type, headingIndex = null, chapterIndex = null) {
      let self = this;
      let items = [];
      this.fields.items.forEach((wrapperItem) => {
        items.push(wrapperItem.id);
        if (wrapperItem.items !== undefined) {
          wrapperItem.items.forEach((item) => {
            items.push(item.id);
          });
        }
      });
      /*if (type === 'headings') {
          let ids = this.fields.headings.map(item => item.id);
          fields.type = 'heading';
          fields.items = ids;
      } else if (type === 'chapters') {
          let heading = this.fields.headings[headingIndex];
          let ids = heading.chapters.map(item => item.id);
          fields.type = 'chapter';
          fields.items = ids;
          fields.heading_id = heading.id;
      } else if (type === 'items') {
          let chapter = this.fields.headings[headingIndex].chapters[chapterIndex];
          let heading = this.fields.headings[headingIndex];
          let ids = chapter.items.map(item => item.id);
          fields.type = 'items';
          fields.items = ids;
          fields.heading_id = heading.id;
          fields.chapter_id = chapter.id;
      }*/
      axios
        .put(
          `/api/v1/lms/product/${this.$props.productId}/sort`,
          {
            items: items,
          },
          {
            headers: {
              Authorization: `Bearer ${self.authToken}`,
            },
          },
        )
        .then(
          (res) => {
            this.toast.success(res.data.message);
          },
          (res) => {
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
          },
        );
    },
    storeItem(wrapperItemId, wrapperIndex) {
      if (this.item.type == 14 && !this.eventAt) {
        this.toast.error('تاریخ برگزاری را وارد کنید');
        return;
      }
      let self = this;
      self.isLoading = true;
      axios
        .post(
          `/api/v1/lms/product/${self.$props.productId}/item`,
          {
            chapter_id: wrapperItemId,
            title: self.item.title,
            type: self.item.type,
            payload: { event_at: self.eventAt },
          },
          {
            headers: {
              Authorization: `Bearer ${self.authToken}`,
            },
          },
        )
        .then(
          (res) => {
            self.isLoading = false;
            let currentChapter = self.fields.items[wrapperIndex];
            if (currentChapter.items === undefined) {
              currentChapter.items = [];
            }
            currentChapter.items.push(res.data.data.product_item);
            self.item.title = '';
            self.item.type = 2;
            self.fields.stats = res.data.data.stats;
          },
          (res) => {
            self.isLoading = false;
            if (res.response.status === 422) {
              let messages = res.response.data.data;
              for (const index in messages) {
                this.toast.error(messages[index][0]);
              }
            } else {
              this.toast.error('خطایی رخ داده است');
            }
          },
        );
    },
    scheduledItem(item) {
      let self = this;
      self.isLoading = true;
      axios
        .put(
          `/api/v1/lms/product-item/${item.id}/schedule`,
          {
            schedule_date: item.scheduled_for,
          },
          {
            headers: {
              Authorization: `Bearer ${self.authToken}`,
            },
          },
        )
        .then(
          (res) => {
            self.isLoading = false;
            this.toast.success(res.data.message);
          },
          (res) => {
            self.isLoading = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
          },
        );
    },
    openQuestionItem(item) {
      let self = this;
      let quiz_type = 'hybrid';
      let is_wrapper = 1;
      if (item.type === self.fields.items_type['Quiz']) {
        quiz_type = 'multi_choice';
        is_wrapper = 0;
      }
      if (item.type === self.fields.items_type['Kata']) {
        quiz_type = 'descriptive';
        is_wrapper = 1;
      }
      let url = `/core/quiz/manager?product_item_id=${item.id}&type=${quiz_type}&is_wrapper=${is_wrapper}&menu=lms`;
      window.open(url);
    },
    openAnswersheetItem(item) {
      let url = `/core/quiz/answersheet/list?product_item_id=${item.id}&menu=lms`;
      window.open(url);
    },
    openChapterBox(wrapperItem) {
      if (this.currentChapterIndex === wrapperItem.id) {
        this.currentChapterIndex = null;
      } else {
        this.currentChapterIndex = wrapperItem.id;
      }
    },
    searchChapters(event) {
      let self = this;
      let query = event.query;
      axios
        .get(
          `/api/v1/lms/product/${this.$props.productId}/search-chapters?s=${query}`,
          {
            headers: {
              Authorization: `Bearer ${self.authToken}`,
            },
          },
        )
        .then(
          (res) => {
            self.importedChapters.chapters = res.data.data;
          },
          (res) => {
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
          },
        );
    },
    importChapters() {
      let self = this;
      let ids = self.importedChapters.selected.map((item) => item.id);
      self.isLoading = true;
      axios
        .post(
          `/api/v1/lms/product/${this.$props.productId}/import-chapter`,
          {
            chapter_ids: ids,
          },
          {
            headers: {
              Authorization: `Bearer ${self.authToken}`,
            },
          },
        )
        .then(
          (res) => {
            self.isLoading = false;
            self.fields.items = [
              ...self.fields.items,
              ...res.data.data.new_chapters,
            ];
            self.importedChapters.selected = [];
            self.importedChapters.chapters = [];
          },
          (res) => {
            self.isLoading = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
          },
        );
    },
    toggleObject(item, items, checked) {
      let current = null;
      if (
        item.type === this.fields.items_type['Chapter'] ||
        item.type === this.fields.items_type['Heading']
      ) {
        current = item;
      } else {
        let cptr = items.find(({ id }) => id === item.parent_id);
        if (cptr && cptr.items) {
          current = cptr.items.find(({ id }) => id === item.id);
        }
      }

      if (
        !checked &&
        item.type !== this.fields.items_type['Chapter'] &&
        item.type !== this.fields.items_type['Heading']
      ) {
        let chapter = items.find(({ id }) => id === item.parent_id);
        if (
          chapter.items.length > 0 &&
          chapter.items.filter(({ is_published }) => is_published).length <= 1
        ) {
          chapter.is_published = false;
        }
      }
      if (!checked && item.type === this.fields.items_type['Chapter']) {
        let chapter = item;
        if (
          chapter.items.length > 0 &&
          chapter.items.filter(({ is_published }) => is_published).length > 0
        ) {
          chapter.items.forEach((item) => (item.is_published = false));
        }
      }

      if (current) {
        current.is_published = !current.is_published;
      }
    },
  },
};
</script>

<style>
.cu-pointer {
  cursor: pointer;
}

.cu-not-allowed {
  cursor: not-allowed;
}

span.p-confirm-dialog-message {
  margin-right: 1rem !important;
}

.p-dialog-mask.p-component-overlay.p-component-overlay-enter {
  z-index: 100000000000 !important;
}

.handle {
  cursor: move !important;
}
</style>
