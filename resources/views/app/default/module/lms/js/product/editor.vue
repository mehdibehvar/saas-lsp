<template>
    <ConfirmDialog/>
    <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
               :color="'#1a77f3'"/>
    <section class="md drawer-lg drawer-section no-header min-h-fit sticky-top">
        <div class="content padding-x">
            <div class="list">
                <a href="#" v-for="heading in fields.headings">
                    <i class="icon si-chart-bar-r"></i>
                    <span class="truncate">
{{ heading.title }}</span>
                </a>
            </div>
        </div>
    </section>
    <section>
        <div class="header row">
            <div class="col-xl-6 col-lg-12 d-inline-flex">
                <button class="btn-circle sm drawer-section-btn ms-4 d-lg-none d-flex">
                    <i class="si-menu-r"></i>
                </button>
                <div class="list-separator sm overflow-x-scroll flex-grow-1 flex-nowrap">
                        <span>
                        <i class="si-align-left-r"></i>
                        {{ fields.stats.headings_count }} بخش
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
                    <span>
                        <i class="si-webcam"></i>
                        {{ fields.stats.webinars_count }} وبینار
                        </span>
                </div>
            </div>
            <div class="col-xl-2 col-sm-4">
                <a href="#" class="btn-primary sm w-100">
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
                    افزودن بخش
                </a>
            </div>
        </div>
        <div class="content">
            <template v-for="(heading,headingIndex) in fields.headings">
                <div class="d-flex m-3 align-items-center">
                    <i class="icon sm si-arrows-move-2-r"></i>
                    <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                    <span class="title lg font-weight-bold">{{ heading.title }}</span>
                    <a @click="edit('heading',heading,headingIndex)"
                       class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                    <a @click="remove('heading',heading,headingIndex)"
                       class="row-icon btn-circle sm si-trash-2"></a>
                </div>
                <template v-for="(chapter,chapterIndex) in heading.chapters">
                    <div @click="currentChapterIndex = chapterIndex" class="list-row cu-pointer"
                         :class="{'active' : currentChapterIndex === chapterIndex}">
                        <div class="content overflow-x-scroll">
                            <i class="icon sm si-arrows-move-2-r"></i>
                            <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                            <span class="title lg">{{ chapter.title }}</span>
                            <a @click="edit('chapter',chapter,headingIndex,chapterIndex)"
                               class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                            <a @click="remove('chapter',chapter,headingIndex,chapterIndex)"
                               class="row-icon btn-circle sm si-trash-2"></a>
                        </div>
                        <div class="footer" :class="{'active' : currentChapterIndex === chapterIndex}">
                            <div class="card-inline padding-0 table-responsive overflow-x-scroll">
                                <table class="flex-align-item-center gap-0 item-padding">
                                    <tbody>
                                    <template v-for="(item,itemIndex) in chapter.items">
                                        <tr>
                                            <td class="hover-action">
                                                <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                                <input type="checkbox" class="switch mx-sm-4 mx-3">
                                                <i class="icon sm si-clock ms-sm-4 text-secondary-70"
                                                   title="منتشر شده در ۰۱ مرداد ۱۴۰۱"></i>
                                                <i class="icon sm si-play me-4 ms-2 text-secondary-70"></i>
                                                <span class="fw-600">{{ item.title }}</span>
                                                <a @click="showModal('attachment')" class="btn sm ms-3 ha-show me-auto">
                                                    <i class="si-export-r"></i>
                                                    <span class="d-none d-lg-inline-flex">آپلود</span>
                                                </a>
                                                <a class="ha-show btn-circle xs si-edit-3 text-warning"></a>
                                                <a @click="remove('item',item,headingIndex,chapterIndex,itemIndex)"
                                                   class="ha-show btn-circle xs si-trash-2 text-danger"></a>
                                                <span class="badge-success sm ha-d-none me-2 me-lg-0">
                                            25 <i class="si-play-circle"></i>
                                        </span>
                                            </td>
                                        </tr>
                                    </template>
                                    </tbody>
                                </table>
                                <form class="item-save-form input-group m-4 mt-0"
                                      action="https://dev.7learn.com/app/product/items" method="post"
                                      autocomplete="off">
                                    <input type="hidden" name="course_id" value="60">
                                    <input type="hidden" name="chapter_id" value="6967">
                                    <select name="type" class="max-w-fit">
                                        <option value="video" selected="">افزودن جلسه ویدیویی</option>
                                        <option value="podcast">افزودن جلسه صوتی</option>
                                        <option value="text">افزودن جلسه متنی</option>
                                        <option value="kata">افزودن تمرین</option>
                                        <option value="quiz">افزودن آزمون</option>
                                        <option value="form">افزودن فرم (جمع آوری اطلاعات)</option>
                                        <option value="webinar">افزودن وبینار</option>
                                    </select>
                                    <input type="text"
                                           placeholder="یک عنوان گویا بین ۱۰ تا ۱۰۰ حرف برای جلسه بنویسید...">
                                    <button type="submit" class="si-plus-r"></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>
            </template>
            <div class="container">
                <div class="row mt-4 px-0 px-md-4">
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-4 col-6 me-auto">
                        <a @click="showModal('heading')" class="btn w-100">
                            <i class="si-list-unordered-3 icon"></i>
                            افزودن سرتیتر
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-4 col-6">
                        <a @click="showModal('chapter')" class="btn w-100">
                            <i class="si-playlist-plus icon"></i>
                            افزودن بخش
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4  col-lg-12 col-sm-4">
                        <a href="add.php" class="btn-secondary w-100">
                            <i class="si-tv-r icon"></i>
                            افزودن آزمون پایانی
                        </a>
                    </div>
                    <div class="col-12 d-flex align-items-center mt-md-4">
                        <form class="card" style="background: var(--primary-5)"
                              action="/app/product/60/import-chapters" method="post"
                              data-after-success="refre111sh">
                                <span class="header"
                                      style="background: var(--primary-3)">افزودن سرفصل از دوره های دیگر</span>
                            <div>
                                <div class="row">
                                    <div class="col-xl-8">
                                        <div class="input-group">
                                            <label>جستجو در سرفصل ها</label>
                                            <select name="" id="" class="select-js-add">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <button class="btn-primary w-100">افزودن سرفصل ها به دوره</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <cp-heading-modal ref="heading-modal"/>
    <cp-chapter-modal ref="chapter-modal"/>
    <cp-attachment-modal ref="attachment-modal"/>
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import headingModal from "./components/editor/heading-modal.vue";
import chapterModal from "./components/editor/chapter-modal.vue";
import attachmentModal from "./components/editor/attachment-modal.vue";
import ConfirmDialog from 'primevue/confirmdialog';


export default {
    components: {
        'v-loading': Loading,
        'cp-heading-modal': headingModal,
        'cp-chapter-modal': chapterModal,
        'cp-attachment-modal': attachmentModal,
        ConfirmDialog,
    },
    props: {
        productId: Number
    },
    data() {
        return {
            isLoading: false,
            currentChapterIndex: null,
            fields: {
                headings: [],
                stats: {
                    headings_count: 0,
                    chapters_count: 0,
                    items_count: 0,
                    katas_count: 0,
                    quiz_count: 0,
                    webinars_count: 0,
                    videos_count: 0
                },
            }
        }
    },
    mounted() {
        let self = this;
        let productId = this.$props.productId;
        self.isLoading = true;
        axios.get(`/api/v1/lms/product/${productId}/rich`).then(res => {
            self.isLoading = false;
            self.fields = res.data.data;
        }, res => {
            self.isLoading = false;
            toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        })
    },
    methods: {
        showModal(refName) {
            this.$refs[refName + '-modal'].forceRender();
            this.$refs[refName + '-modal'].show();
        },
        edit(refName, item, headingIndex, chapterIndex = null) {
            this.$refs[refName + '-modal'].forceRender();
            this.$refs[refName + '-modal'].assignEditFields(item, headingIndex, chapterIndex);
        },
        remove(type, item, headingIndex = null, chapterIndex = null, itemIndex = null) {
            let self = this;
            this.$confirm.require({
                message: 'آیا می خواهید حذف کنید ؟',
                header: 'حدف',
                icon: 'pi pi-exclamation-triangle',
                accept: () => {
                    self.isLoading = true;
                    axios.delete(`/api/v1/lms/product-item/${item.id}/delete`, {
                        data: {
                            "confirmation_text": "imsure"
                        }
                    }).then(res => {
                        self.isLoading = false;
                        switch (type) {
                            case 'heading':
                                self.fields.headings.splice(headingIndex, 1);
                                break;
                            case  'chapter':
                                self.fields.headings[headingIndex].chapters.splice(chapterIndex, 1);
                                break;
                            case 'item':
                                self.fields.headings[headingIndex].chapters[chapterIndex].items.splice(itemIndex, 1);
                                break;
                        }
                    }, res => {
                        self.isLoading = false;
                        toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                    });
                },
            });
        },

    }
}
</script>

<style>
.cu-pointer {
    cursor: pointer;
}

span.p-confirm-dialog-message {
    margin-right: 1rem !important;
}
</style>
