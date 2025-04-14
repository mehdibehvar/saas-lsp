<template>
  <ConfirmDialog :accept-label="'Custom Yes'" :reject-label="'Custom No'"/>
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
        <div class="list-separator sm overflow-x-scroll flex-grow-1 flex-nowrap">
          <span v-for="typeCount in typeCounts" :data-tooltip="typeCount.title">
            <i :class="typeCount.icon"></i>
            <small>{{ typeCount.count }} {{ typeCount.title }}</small>
          </span>
        </div>
      </div>
      <div class="col-xl-2 col-sm-4">
        <a :href="openProductPage()"
           class="btn-primary sm w-100"
        >
          <i class="si-tv-r"></i>
          مشاهده دوره
        </a>
      </div>
      <div class="col-xl-2 col-sm-4 col-6">
        <a @click="showModal(ElementAction.Store, ProductItemType.Heading)" class="btn sm w-100">
          <i class="si-list-unordered-3"></i>
          افزودن سرتیتر
        </a>
      </div>
      <div class="col-xl-2 col-sm-4 col-6">
        <a @click="showModal(ElementAction.Store, ProductItemType.Chapter)" class="btn sm w-100">
          <i class="si-playlist-plus"></i>
          افزودن سرفصل
        </a>
      </div>
    </div>
    <div class="content">
      <draggable
          v-model="chapters"
          item-key="id"
          filter=".ignore"
          handle=".handle"
          tag="div"
          :component-data="{ as: 'transition-group' }"
          group="chapters"
          @start="startSort"
          @end="sort"
      >
        <template #item="{ element: chapter }">
          <div>
            <div class="list-row cu-pointer" :class="{ active: chapter.isOpen }">
              <div @click="toggleChapterBox(chapter)" class="content overflow-x-scroll">
                <i class="icon sm si-arrows-move-2-r handle"></i>
                <input
                    @click.stop="toggle($event, chapter)"
                    :checked="chapter.is_published"
                    type="checkbox"
                    class="switch ms-2 ms-sm-4 me-sm-2"
                />
                <span class="title lg"
                      :class="{ 'text-secondary-15': chapter.type.name === ProductItemType.Heading.name }">
                  {{ chapter.title }}
                </span>
                <a @click.stop="showModal(ElementAction.Update, chapter.type, chapter)"
                   class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                <a @click.stop="remove(chapter)" class="row-icon btn-circle sm si-trash-2"></a>
              </div>
              <div
                  v-if="chapter.type.name !== ProductItemType.Heading.name"
                  class="footer"
                  :class="{ active: chapter.isOpen }"
              >
                <div class="card-inline padding-0">
                  <table class="flex-align-item-center item-padding">
                    <draggable
                        v-model="chapter.items"
                        item-key="id"
                        filter=".ignore"
                        handle=".handle"
                        tag="tbody"
                        group="items"
                        @start="startSort"
                        @end="sort"
                    >
                      <template #item="{ element }">
                        <tr>
                          <td class="hover-action position-relative">
                            <div class="align-items-center gap-3 border-radius-base p-2 d-none d-md-flex"
                                 :class="[element.is_published ? 'bg-primary-7' : 'bg-secondary-5']">
                              <i class="handle icon sm si-arrows-move-2-r text-secondary-70 hoverable"></i>
                              <input
                                  @change="toggle($event, element)"
                                  :checked="element.is_published"
                                  type="checkbox"
                                  class="switch"
                              />
                              <template v-if="element.is_published">
                                <i class="icon sm si-clock text-primary text-secondary-70 cu-not-allowed"
                                   :data-tooltip="'منتشر شده در ' + element.published_at.jalali.human"></i>
                              </template>
                              <template v-else>
                                <div class="d-flex">
                                  <date-picker
                                      v-model="element.scheduled_for"
                                      format="YYYY-MM-DD HH:mm:00"
                                      display-format="jYYYY-jMM-jDD HH:mm"
                                      :custom-input="'.custom-input' + element.id"
                                      @change="scheduledItem(element)"
                                      type="datetime"
                                  />
                                  <i class="icon sm si-clock text-primary" :class="'custom-input' + element.id"></i>
                                </div>
                              </template>
                            </div>
                            <div class="d-flex flex-column gap-2 align-items-start">
                              <div class="d-flex align-items-center gap-3 border-radius-base p-2 d-md-none"
                                   :class="[element.is_published ? 'bg-primary-7' : 'bg-secondary-5']">
                                <i class="handle icon sm si-arrows-move-2-r text-secondary-70 hoverable"></i>
                                <input
                                    @change="toggle($event, element)"
                                    :checked="element.is_published"
                                    type="checkbox"
                                    class="switch"
                                />
                                <template v-if="element.is_published">
                                  <i class="icon sm si-clock text-primary text-secondary-70 cu-not-allowed"
                                     :data-tooltip="'منتشر شده در ' + element.published_at.jalali.human"></i>
                                </template>
                                <template v-else>
                                  <div class="d-flex">
                                    <date-picker
                                        v-model="element.scheduled_for"
                                        format="YYYY-MM-DD HH:mm:00"
                                        display-format="jYYYY-jMM-jDD HH:mm"
                                        :custom-input="'.custom-input' + element.id"
                                        @change="scheduledItem(element)"
                                        type="datetime"
                                    />
                                    <i class="icon sm si-clock text-primary" :class="['custom-input' + element.id]"></i>
                                  </div>
                                </template>
                              </div>
                              <div class="d-flex align-items-start align-items-md-center gap-2">
                                <i class="icon sm me-md-3 position-relative--md top-pos-9"
                                   :class="iconItem(element)"></i>
                                <span class="fw-600 ps-5">{{ element.title }}</span>
                              </div>
                            </div>
                            <div class="absolute-over-tr">
                              <a
                                  @click="openQuestionPage(element)"
                                  class="btn-square btn-light-secondary xs ha-show d-none-to-flex w-fit d-none d-lg-flex"
                              >
                                <i class="si-question"></i>
                                <span class="d-none d-lg-inline-flex">سوالات</span
                                >
                              </a>
                              <a
                                  @click="openAnswersheetPage(element)"
                                  v-if="element.type.name === 'Kata' || element.type.name === 'Quiz'"
                                  class="btn-square btn-light-secondary xs ha-show d-none-to-flex w-fit d-none d-lg-flex"
                              >
                                <i class="si-book-queue"></i>
                                <span class="d-none d-lg-inline-flex">پاسخ‌نامه‌ها</span>
                              </a>
                              <a
                                  @click="showModalAttachment(element)"
                                  class="btn-square btn-light-secondary xs ha-show d-none-to-flex w-fit d-none d-lg-flex"
                              >
                                <i class="si-export-r"></i>
                                <span class="d-none d-lg-inline-flex">آپلود</span
                                >
                              </a>
                              <a
                                  @click="showModal(ElementAction.Update, element.type, element)"
                                  class="ha-show d-none-to-flex btn-square btn-light-secondary xs si-edit-3 d-none d-lg-flex"
                              ></a>
                              <a
                                  @click="remove(element)"
                                  class="ha-show d-none-to-flex btn-square btn-light-secondary xs si-trash-2 d-none d-lg-flex"
                              ></a>
                              <span v-if="typeof element.main_video === 'object' && element.main_video !== null && Object.keys(element.main_video).length > 0"
                                    class="badge-success sm ha-d-none d-none d-lg-flex">
                                1
                                <i class="si-play-circle"></i>
                              </span>
                              <span v-if="element.type.name === ProductItemType.Kata.name && element.question_count > 0"
                                    class="badge-success sm ha-d-none d-none d-lg-flex">
                                {{ element.question_count }}
                                <i :class="ProductItemType.Kata.icon"></i>
                              </span>
                              <span v-if="element.type.name === ProductItemType.Quiz.name && element.question_count > 0"
                                    class="badge-success sm ha-d-none d-none d-lg-flex">
                                {{ element.question_count }}
                                <i :class="ProductItemType.Quiz.icon"></i>
                              </span>
                              <!--                                  <span-->
                              <!--                                    v-if="-->
                              <!--                                      item.attachments_count.audios !==-->
                              <!--                                      undefined-->
                              <!--                                    "-->
                              <!--                                    class="badge-success sm ha-d-none d-none d-lg-flex"-->
                              <!--                                  >-->
                              <!--                                    {{ item.attachments_count.audios }}-->
                              <!--                                    <i class="si-fast-forward"></i>-->
                              <!--                                  </span>-->
                              <!--                                  <span-->
                              <!--                                    v-if="-->
                              <!--                                      item.attachments_count.attachments !==-->
                              <!--                                      undefined-->
                              <!--                                    "-->
                              <!--                                    class="badge-success sm ha-d-none d-none d-lg-flex"-->
                              <!--                                  >-->
                              <!--                                    {{ item.attachments_count.attachments }}-->
                              <!--                                    <i class="si-paperclip-2-r"></i>-->
                              <!--                                  </span>-->
                              <a
                                  :href="openItemPage(element)"
                                  target="_blank"
                                  class="ha-show d-none-to-flex btn-square btn-light-secondary xs si-eye d-none d-lg-flex"
                              ></a>
                              <div class="dropdown left border-radius-50 d-flex d-lg-none">
                                <button class="btn-square btn-light-secondary xs si-more-vert"></button>
                                <div class="menu">
                                  <div class="d-flex gap-2">
                                    <span v-if="typeof element.main_video === 'object' && element.main_video !== null && Object.keys(element.main_video).length > 0"
                                          class="badge-success sm ps-3">
                                      <i class="si-play-circle text-white"></i>
                                      1
                                      ویدیو
                                    </span>
                                    <span
                                      v-if="element.type.name === ProductItemType.Kata.name && element.question_count > 0"
                                      class="badge-success sm ps-3">
                                        <i :class="ProductItemType.Kata.icon" class="text-white"></i>
                                        {{ element.question_count }}
                                        سوال
                                    </span>
                                    <span
                                      v-if="element.type.name === ProductItemType.Quiz.name && element.question_count > 0"
                                      class="badge-success sm ps-3">
                                      <i :class="ProductItemType.Quiz.icon" class="text-white"></i>
                                      {{ element.question_count }}
                                      سوال
                                    </span>
                                      <!--                                        <span-->
                                      <!--                                          v-if="-->
                                      <!--                                            item.attachments_count.audios !==-->
                                      <!--                                            undefined-->
                                      <!--                                          "-->
                                      <!--                                          class="badge-success sm ps-3"-->
                                      <!--                                        >-->
                                      <!--                                          <i-->
                                      <!--                                            class="si-fast-forward text-white"-->
                                      <!--                                          ></i>-->
                                      <!--                                          {{ item.attachments_count.audios }}-->
                                      <!--                                          فایل صوتی-->
                                      <!--                                        </span>-->
                                      <!--                                        <span-->
                                      <!--                                          v-if="-->
                                      <!--                                            item.attachments_count-->
                                      <!--                                              .attachments !== undefined-->
                                      <!--                                          "-->
                                      <!--                                          class="badge-success sm ps-3"-->
                                      <!--                                        >-->
                                      <!--                                          <i-->
                                      <!--                                            class="si-paperclip-2-r text-white"-->
                                      <!--                                          ></i>-->
                                      <!--                                          {{-->
                                      <!--                                            item.attachments_count.attachments-->
                                      <!--                                          }}-->
                                      <!--                                          پیوست-->
                                      <!--                                        </span>-->
                                  </div>
                                  <a @click="openQuestionPage(element)" class="sm">
                                    <i class="sm si-question"></i>
                                    سوالات
                                  </a>
                                  <a @click="openAnswersheetPage(element)" class="sm"
                                     v-if="element.type.name === 'Kata' || element.type.name === 'Quiz'">
                                    <i class="sm si-book-queue"></i>
                                    پاسخ‌نامه‌ها
                                  </a>
                                  <a @click="showModalAttachment(element)" class="sm">
                                    <i class="sm si-export-r"></i>
                                    آپلود
                                  </a>
                                  <a @click="showModal(ElementAction.Update, element.type, element)" class="sm">
                                    <i class="sm si-edit-3"></i>
                                    ویرایش آیتم
                                  </a>
                                  <a @click="remove(element)" class="sm">
                                    <i class="sm si-trash-2"></i>
                                    حذف آیتم
                                  </a>
                                  <a :href="openItemPage(element)" class="sm">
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
                    <select v-model="newItems[chapter.id].type" name="type" class="max-w-fit">
                      <template
                          v-for="(type, value) in product.item_types">
                        <option :value="value">افزودن {{ type }}</option>
                      </template>
                    </select>
                    <input
                        @keyup.enter="create(chapter)"
                        type="text"
                        v-model="newItems[chapter.id].title"
                        placeholder="یک عنوان گویا بین ۱۰ تا ۱۰۰ حرف برای جلسه بنویسید..."
                    />
                    <date-picker
                        v-if="newItems[chapter.id] && Number(newItems[chapter.id].type) === ProductItemType.Event.value"
                        v-model="newItems[chapter.id].event_at"
                        format="YYYY-MM-DD HH:mm:00"
                        display-format="jYYYY-jMM-jDD HH:mm"
                        type="datetime"
                        placeholder="تاریخ برگزاری"
                    />
                    <button
                        class="icon si-plus-r"
                        @click="create(chapter)"
                    ></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </template>
      </draggable>
      <div class="container">
        <div class="row mt-4 px-0 px-md-4">
          <div
              class="col-12 d-flex flex-wrap flex-row-reverse align-items-center gap-base"
          >
            <a @click="showModal(ElementAction.Store, ProductItemType.Chapter)" class="btn sm flex-1--lg">
              <i class="si-playlist-plus icon"></i>
              افزودن سرفصل
            </a>
            <a @click="showModal(ElementAction.Store, ProductItemType.Heading)" class="btn sm flex-1--lg">
              <i class="si-list-unordered-3 icon"></i>
              افزودن سرتیتر
            </a>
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
  <attachment-modal
      v-if="showAttachModal"
      @update:show="showAttachModal = $event"
      :field="modalData"
      :uploadTypes="product.upload_types"
      ref="attachment-modal"
      @uploaded="uploaded"
  />
  <modal :unique-id="uniqueId" ref="modal" @handle="handle"/>
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import AttachmentModal from './components/editor/attachment-modal.vue';
import Modal from './components/editor/modal.vue';
import DatePicker from 'vue3-persian-datetime-picker';
import ConfirmDialog from 'primevue/confirmdialog';
import draggable from 'vuedraggable';
import AutoComplete from 'primevue/autocomplete';
import {route} from 'ziggy-js';
import {toastErrorMessages} from "../../../../../assets/js/app/utilities/v3-errorHandler";
import {lmsProductApi, lmsProductItemApi} from "../../../../../assets/js/app/utilities/apiPath";
import {toastSuccessMessage} from "../../../../../assets/js/app/utilities/v3-successHandler";
import {get, post, put, del} from "../../../../../assets/js/app/utilities/httpClient/httpClient";
import {ProductItemType, ElementAction} from "./util";
import {filterBuilderService} from "../../../../../assets/js/app/filterBuilderService";

export default {
  components: {
    'v-loading': Loading,
    'attachment-modal': AttachmentModal,
    'modal': Modal,
    DatePicker,
    draggable,
    ConfirmDialog,
    AutoComplete,
  },
  props: {
    productId: String,
    uniqueId: String,
  },
  data() {
    return {
      isLoading: false,
      product: null,
      chapters: [],
      importedChapters: {
        selected: [],
        chapters: [],
      },
      showAttachModal: false,
      modalData: null,
      oldChapters: [],
      newItems: {}
    };
  },
  computed: {
    ElementAction() {
      return ElementAction
    },
    ProductItemType() {
      return ProductItemType
    },
    typeCounts() {
      const counts = [];

      Object.values(ProductItemType).forEach(type => {

        const chapterCount = this.chapters.filter(chapter => chapter.type.name === type.name).length;

        const itemCount = this.chapters.reduce((acc, chapter) => {
          return acc + (chapter.items ? chapter.items.filter(item => item.type.name === type.name).length : 0);
        }, 0);

        if (chapterCount + itemCount > 0) {
          counts.push({
            title: type.to_persian,
            icon: type.icon,
            count: chapterCount + itemCount
          });
        }
      });

      return counts;
    },
    lastOrder() {
      return this.chapters.reduce((sum, chapter) => (sum + 1) + (chapter.items ? chapter.items.length : 0), 0) + 1;
    },
  },
  async mounted() {
    try {
      this.isLoading = true
      const filter = (new filterBuilderService(lmsProductApi.PRODUCT_SHOW(this.productId)))
          .includeRelation(['chaptersAndHeadings.items']);

      const response = await get(filter.buildURL());

      if (response.status === true) {
        this.product = response.result;

        this.insertElements(this.product.chaptersAndHeadings);
      } else {
        toastErrorMessages(response);
      }
    } catch (error) {
      console.error(error);
    } finally {
      this.isLoading = false
    }
  },
  methods: {
    showModal(action, type, element) {
      let order = element ? element.order : this.lastOrder;
      this.$refs['modal'].render(action, type, order, element);
    },
    hideModal() {
      this.$refs['modal'].hide()
    },
    showModalAttachment(element) {
      this.showAttachModal = true;
      this.modalData = element;
    },
    create(chapter) {
      const newItem = this.newItems[chapter.id] ?? null;
      if (!newItem || !newItem.title || !newItem.type) {
        this.toast.error('اطلاعات وارد شده نامعتبر است.');
        return;
      }
      if (!newItem || newItem.type === ProductItemType.Event.value && !newItem.event_at) {
        this.toast.error('تاریخ برگزاری را وارد کنید.');
        return;
      }

      let data = {
        product_id: this.productId,
        parent_id: chapter.id,
        title: newItem.title,
        type: newItem.type,
        order: this.lastOrder,
        payload: {event_at: newItem.event_at},
      };
      this.store(data, () => {
        this.definitionNewItem(chapter);
      })
    },
    remove(element) {
      if (!element.parent_id && element.is_published) {
        this.toast.error('جلسه منتشر شده قابل حذف نیست.');
        return;
      }
      this.$confirm.require({
        message: 'آیا از حذف این آیتم مطمئنید ؟',
        header: 'تاییدیه حذف',
        acceptLabel: 'بلی',
        rejectLabel: 'نه',
        accept: async () => {
          try {
            this.isLoading = true
            const response = await del(lmsProductItemApi.PRODUCT_ITEM_DELETE(element.id));

            if (response.status === true) {
              this.removeElement(element)
              toastSuccessMessage(response);
            } else {
              toastErrorMessages(response);
            }
          } catch (error) {
            console.error(error);
          } finally {
            this.isLoading = false
          }
        },
      });
    },
    async toggle(event, element) {
      try {
        let updatedAt = new Date().toISOString();
        this.isLoading = true
        const response = await put(
            lmsProductItemApi.PRODUCT_ITEM_UPDATE(element.id),
            {published_at: element.is_published ? null : updatedAt}
        );

        if (response.status === true) {
          element = this.updateElement(response.result);
          this.toast.success(element.is_published ? 'جلسه منتشر شد.' : 'جلسه پیش‌نویس شد.');
        } else {
          event.target.checked = element.is_published;
          toastErrorMessages(response);
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false
      }
    },
    async scheduledItem(element) {
      try {
        this.isLoading = true
        const response = await put(
            lmsProductItemApi.PRODUCT_ITEM_UPDATE(element.id),
            {
              type: element.type.value,
              scheduled_for: element.scheduled_for,
            }
        );

        if (response.status === true) {
          toastSuccessMessage(response);
        } else {
          toastErrorMessages(response);
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false
      }
    },
    async searchChapters(event) {
      let query = event.query;
      let productId = this.productId;
      try {
        this.isLoading = true
        const filter = (new filterBuilderService(lmsProductItemApi.PRODUCT_ITEM_INDEX))
            .addComparisonFilter('product_id', '!=', productId)
            .addComparisonFilter('type', '=', 1)
            .addSearchFilter('title', query);

        const response = await get(filter.buildURL());

        if (response.status === true) {
          this.importedChapters.chapters = response.result;
        } else {
          toastErrorMessages(response);
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false
      }
    },
    async importChapters() {
      let ids = this.importedChapters.selected.map((item) => item.id);
      try {
        this.isLoading = true
        const response = await put(lmsProductItemApi.PRODUCT_ITEM_IMPORT_CHAPTER, {
          product_id: this.productId,
          chapters: ids
        });

        if (response.status === true) {
          this.insertElements(response.result)
          this.importedChapters.selected = [];
          this.importedChapters.chapters = [];
          toastSuccessMessage(response)
        } else {
          toastErrorMessages(response);
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false
      }
    },
    startSort() {
      this.oldChapters = JSON.parse(JSON.stringify(this.chapters));
    },
    async sort() {
      const sortedItems = this.chapters.flatMap(chapter => {
        const chapterItems = chapter.items ? chapter.items.map(item => ({id: item.id, parent_id: chapter.id})) : [];
        return [{id: chapter.id, parent_id: null}, ...chapterItems];
      });

      try {
        this.isLoading = true;
        const response = await put(lmsProductItemApi.PRODUCT_ITEM_SORT, {
          product_id: this.productId,
          items: sortedItems
        });

        if (response.status === true) {
          this.reOrder();
          toastSuccessMessage(response);
        } else {
          toastErrorMessages(response);
          this.chapters = JSON.parse(JSON.stringify(this.oldChapters));
          this.oldChapters = [];
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false;
      }
    },
    handle(action, type, order, element) {
      let data = [];
      if (action.value === ElementAction.Store.value) {
        data = {
          product_id: this.productId,
          parent_id: element.parent_id ?? null,
          type: type.value,
          title: element.title,
          description: element.description,
          is_demo: element.is_demo,
          order: order,
        }
        this.store(data, () => {
          this.hideModal();
        });
        return;
      }
      data = {
        title: element.title,
        description: element.description,
        is_demo: element.is_demo,
        order: order,
      }
      this.update(element.id, data, () => {
        this.hideModal();
      });
    },
    async store(data, callable) {
      try {
        this.isLoading = true;
        const response = await post(lmsProductItemApi.PRODUCT_ITEM_STORE, data);

        if (response.status === true) {
          this.insertElement(response.result);
          callable();
          toastSuccessMessage(response);
        } else {
          toastErrorMessages(response);
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false;
      }
    },
    async update(id, data, callable) {
      try {
        this.isLoading = true
        const response = await put(lmsProductItemApi.PRODUCT_ITEM_UPDATE(id), data);

        if (response.status === true) {
          this.updateElement(response.result);
          callable();
          toastSuccessMessage(response);
        } else {
          toastErrorMessages(response);
        }
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoading = false;
      }
    },
    insertElements(elements) {
      elements.forEach((element) => {
        this.insertElement(element);
      });
    },
    insertElement(element) {
      if (!element.parent_id) {
        this.insertChapter(element);
      } else {
        this.insertItem(element);
      }

      this.sortChapters();
    },
    insertChapter(element) {
      let transformedElement = this.transformElement(element);
      this.chapters.push(transformedElement);
      this.definitionNewItem(transformedElement);
    },
    insertItem(element) {
      const chapter = this.chapters.find(chapter => chapter.id === element.parent_id);
      if (chapter) {
        let transformedElement = this.transformElement(element);
        chapter.items.push(transformedElement);
      }
    },
    updateElement(element) {
      if (!element.parent_id) {
        this.updateChapter(element);
      } else {
        this.updateItem(element);
      }

      this.sortChapters();

      return element;
    },
    updateChapter(element) {
      const chapter = this.chapters.find(ch => ch.id === element.parent_id);
      if (chapter) {
        const chapterIndex = this.chapters.findIndex(chapter => chapter.id === element.id);
        if (chapterIndex !== -1) {
          chapter.items = element.items ?? [];
          this.chapters[chapterIndex] = this.transformElement(element);
        }
      }
    },
    updateItem(element) {
      const chapter = this.chapters.find(ch => ch.id === element.parent_id);
      if (chapter) {
        const itemIndex = chapter.items.findIndex(item => item.id === element.id);
        if (itemIndex !== -1) {
          chapter.items[itemIndex] = this.transformElement(element);
        }
      }
    },
    removeElement(element) {
      if (!element.parent_id) {
        this.removeChapter(element);
      } else {
        this.removeItem(element);
      }

      this.sortChapters();
    },
    removeChapter(element) {
      const chapterIndex = this.chapters.findIndex(chapter => chapter.id === element.id);
      if (chapterIndex !== -1) {
        this.chapters.splice(chapterIndex, 1);
      }
    },
    removeItem(element) {
      const chapter = this.chapters.find(chapter => chapter.id === element.parent_id);
      if (chapter) {
        const itemIndex = chapter.items.findIndex(item => item.id === element.id);
        if (itemIndex !== -1) {
          chapter.items.splice(itemIndex, 1);
        }
      }
    },
    transformElement(element) {
      element.description = element.description ? element.description.full : null;
      element.scheduled_for = element.scheduled_for ? element.scheduled_for.main : null;
      if (element.items && element.items.length > 0) {
        element.items.forEach((item) => this.transformElement(item));
      } else {
        element.items = [];
      }
      return element;
    },
    reOrder() {
      let index = 0;
      this.chapters.map((chapter) => {
        chapter.order = ++index;

          chapter.items.map((item) => {
            item.order = ++index;
          });
      });
    },
    sortChapters() {
      this.chapters.sort((a, b) => a.order - b.order);
      this.chapters.forEach(chapter => {
        if (chapter.items) {
          chapter.items.sort((a, b) => a.order - b.order);
        }
      });
    },
    iconItem(element) {
      return Object.values(ProductItemType).find(item => item.value === element.type.value).icon;
    },
    toggleChapterBox(element) {
      if (element.type.name === ProductItemType.Heading.name) {
        return
      }
      element.isOpen = !element.isOpen
    },
    openQuestionPage(element) {
      let params = {
        product_item_id: element.id,
        type: 'hybrid',
        is_wrapper: 1,
        menu: 'lms',
      };

      if (element.type.name === ProductItemType.Quiz.name) {
        params.type = 'multi_choice';
        params.is_wrapper = 0;
      }
      if (element.type.name === ProductItemType.Kata.name) {
        params.type = 'descriptive';
      }

      window.open(route('core.quiz.manager', params));
    },
    openAnswersheetPage(element) {
      window.open(route('core.quiz.answersheet.list', {'product_item_id': element.id, 'menu': 'lms'}));
    },
    openItemPage(element) {
      return route('course.item', {product: this.product.slug, chapterId: element.parent_id, itemId: element.id});
    },
    openProductPage() {
      return this.product ? route('course.start', {product: this.product.slug}) : '#'
    },
    uploaded(element, media) {
      if (media.collection_name === 'video') {
        element.main_video = media;
      }
      this.updateElement(element)
    },
    definitionNewItem(chapter) {
      this.newItems[chapter.id] = {
        title: '',
        type: ProductItemType.Video.value,
        event_at: null
      };
    }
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
