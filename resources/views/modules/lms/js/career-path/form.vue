<template>
    <ConfirmDialog></ConfirmDialog>
    <section>
        <div class="header p-0 card-info sticky-header">
            <div class="item active">
                <i class="icon si-box"></i>
                <div class="text">
                    <span class="title">افزودن مسیر شغلی</span>
                </div>
            </div>
        </div>
        <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
                   :color="'#1a77f3'"/>
        <div class="row justify-content-center">
            <div class="col-lg-10 padding-y">
                <div class="row align-items-center">

                    <div class="col-xl-4 col-md-6">
                        <div class="input-group">
                            <label>نام فارسی</label>
                            <input type="text" name="name_fa" v-model="fields.name_fa" required>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="input-group ltr">
                            <label>English name</label>
                            <input type="text" name="name_en" v-model="fields.name_en" required>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="input-group ltr">
                            <label>Slug</label>
                            <input type="text" name="slug" v-model="fields.slug" required>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="input-group">
                            <label>مدت زمان پیشنهادی</label>
                            <input type="text" name="days_to_complete" placeholder="تعداد روز"
                                   v-model="fields.days_to_complete">
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <button @click.prevent="save()" class="btn-primary px-5 w-100 w-sm-fit float-start">ذخیره
                        </button>
                    </div>
                    <template v-if="actionForm === 'update'">
                        <div class="col-12">
                            <div class="line-separator">مسیر های شغلی</div>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <template v-for="(type,key,index) in super_types">
                                    <div class="col-xl-4">
                                        <div class="card text-pattern primary h-100">
                                            <div class="header">
                                                <i class="si-star"></i>
                                                {{ type }}
                                            </div>
                                            <div class="px-2" v-if="showCareerPathBox">
                                                <draggable :list="fields?.items[key]" :item-key="index"
                                                           handle=".handle" tag="div"
                                                           @sort="sortItems(key)">
                                                    <template #item="{element,i}">
                                                        <div class="accordion">
                                                            <div class="label">
                                                                <i class="icon handle hoverable si-arrows-move-2-r"></i>
                                                                <span
                                                                    class="truncate fw-700">{{
                                                                        element.title
                                                                    }}</span>
                                                                <i @click="removeProduct(key,element,i)"
                                                                   class="icon si-trash"></i>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </draggable>
                                            </div>
                                            <div class="footer mt-auto">
                                                <AutoComplete
                                                    option-label="title"
                                                    v-model="product_id[key]"
                                                    :suggestions="products[key]"
                                                    @complete="searchProducts($event,key)"/>
                                                <button type="button" @click="addProduct(key)"
                                                        class="btn fs-22 si-plus-r float-start"></button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="line-separator mb-5">
                                فایل‌های صوتی و متنی
                                <button @click="showModalAttachment('text')" class="sm btn-success me-auto">
                                    <i class="si-plus-r"></i>
                                    متن
                                </button>
                                <button @click="showModalAttachment('voice')" class="sm btn-success me-3">
                                    <i class="si-plus-r"></i>
                                    صوت
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <template v-for="(note,index) in fields.notes">
                                <div class="list-row">
                                    <div class="content">
                                        <div class="scrollable">
                                            <div class="list-col">
                                                <span class="title">{{ note.full_name }}</span>
                                                <small class="subtitle">
                                                    {{ note.persian_created_at }}
                                                </small>
                                            </div>
                                            <div v-if="note.type === 'voice'" class="separator si-mic"></div>
                                            <div v-else class="separator si-comment-text"></div>
                                            <div v-if="note.type==='voice'" class="list-col">
        <span class="title">
            <audio controls=""><source
                :src="note.content"
                type="audio/mpeg"></audio>
        </span>
                                            </div>
                                            <div v-else class="list-col xl">
                                                <span class="title">{{ note.content }}</span>
                                            </div>
                                        </div>
                                        <a @click="removeAttachment(note,index)"
                                           class="row-icon btn-circle sm si-trash"></a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>
    <cp-attachment-modal ref="attachment-modal"/>
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import Number from "../../../survey/js/survey-editor/components/number.vue";
import AutoComplete from "primevue/autocomplete";
import ConfirmDialog from 'primevue/confirmdialog';
import draggable from 'vuedraggable'
import attachmentModal from "./components/attachment-modal.vue";


export default {
    components: {
        'v-loading': Loading,
        'cp-attachment-modal': attachmentModal,
        AutoComplete,
        ConfirmDialog,
        draggable,
    },
    props: {
        actionForm: String,
        careerPathId: Number,
        storageApiKey : String,
    },
    data() {
        return {
            isLoading: false,
            showCareerPathBox: false,
            authToken : '',
            super_types: [],
            product_id: [],
            products: [],
            fields: {
                name_fa: "",
                name_en: "",
                slug: "",
                days_to_complete: "",
                items: [],
                notes: [],
            }
        }
    },
    async mounted() {
        let self = this;
        self.authToken = this.$cookies.get('token');
        if (this.$props.actionForm === 'update') {
            self.isLoading = true;
            axios.get(`/api/v1/lms/career-path/${this.$props.careerPathId}/`,{
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.isLoading = false;
                self.fields = res.data.data;
            }, res => {
                self.isLoading = false;
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
            try {
                const res = await axios.get(`/api/v1/lms/career-path/${this.$props.careerPathId}/`,{
                    headers: {
                        'Authorization': `Bearer ${self.authToken}`
                    }
                });
                self.isLoading = false;
                self.fields = res.data.data;
                self.fields['items'] = [];
            } catch (err) {
                // Handle Error Here
                console.error(err);
            }
            try {
                self.isLoading = true;
                const res = await axios.get(`/api/v1/lms/product/super-types/`,{
                    headers: {
                        'Authorization': `Bearer ${self.authToken}`
                    }
                });
                self.isLoading = false;
                self.super_types = res.data.data;
                Object.entries(self.super_types).map(([key, val], index) => {
                    self.fields.items[key] = [];
                    self.products[key] = [];
                    self.product_id[key] = [];
                });
            } catch (err) {
                // Handle Error Here
                self.isLoading = false;
                console.error(err);
            }
            self.isLoading = true;
            axios.get(`/api/v1/lms/career-path/${this.$props.careerPathId}/items`,{
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.isLoading = false;
                if (res.data.data.length !== 0) {
                    self.fields.items = res.data.data;
                }
                self.showCareerPathBox = true;
            }, res => {
                self.isLoading = false;
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        }
    },
    methods: {
        showModalAttachment(type) {
            this.$refs['attachment-modal'].forceRender(type);
            this.$refs['attachment-modal'].show();
        },
        removeAttachment(note, index) {
            let self = this;
            this.$confirm.require({
                message: 'آیا می خواهید حذف کنید ؟',
                header: 'حدف',
                icon: 'pi pi-exclamation-triangle',
                accept: () => {
                    self.isLoading = true;
                    axios.delete(`/api/v1/lms/career-path/${this.$props.careerPathId}/attachment/${note.id}/remove`,{
                        headers: {
                            'Authorization': `Bearer ${self.authToken}`
                        }
                    }).then(res => {
                        self.isLoading = false;
                        this.toast.success(res.data.message);
                        self.fields.notes.splice(index, 1);
                    }, res => {
                        self.isLoading = false;
                        this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                    });
                },
            });
        },
        save() {
            let self = this;
            self.isLoading = true;
            // updating...
            if (this.$props.actionForm === 'update') {
                self.fields.career_path_id = this.$props.careerPathId;
            }
            // saving ...
            axios.post('/api/v1/lms/career-path/save-info', {...this.fields},{
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then((res) => {
                this.toast.success(res.data.message)
                self.isLoading = false;
                window.location.href = '/lms/career-path/list';
            }).catch((res) => {
                self.isLoading = false;
                if (res.response.status === 422) {
                    let messages = res.response.data.data;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
            })
        },
        searchProducts(event, type) {
            let self = this;
            let query = event.query;
            axios.get(`/api/v1/lms/product/search?s=${query}&supertype=${type}`,{
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.products[type] = res.data.data;
            }, res => {
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        },
        addProduct(type) {
            let self = this;
            if (self.product_id[type].length === undefined) {
                let itemId = self.product_id[type].id;
                let itemType = self.product_id[type].item_type;
                self.isLoading = true;
                axios.post(`/api/v1/lms/career-path/${this.$props.careerPathId}/add-item`, {
                    item_id: itemId,
                    item_type: itemType
                },{
                    headers: {
                        'Authorization': `Bearer ${self.authToken}`
                    }
                }).then((res) => {
                    self.fields.items[type].push(self.product_id[type]);
                    this.toast.success(res.data.message)
                    self.isLoading = false;
                }).catch((res) => {
                    self.isLoading = false;
                    if (res.response.status === 422) {
                        let messages = res.response.data.data;
                        for (const index in messages) {
                            this.toast.error(messages[index][0]);
                        }
                    } else {
                        this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                    }
                })
            }
        },
        removeProduct(type, item, index) {
            let self = this;
            this.$confirm.require({
                message: 'آیا می خواهید حذف کنید ؟',
                header: 'حدف',
                icon: 'pi pi-exclamation-triangle',
                accept: () => {
                    self.isLoading = true;
                    axios.delete(`/api/v1/lms/career-path/${this.$props.careerPathId}/remove-item`, {
                        data: {
                            item_id: item.id,
                            item_type: item.item_type,
                        },
                        headers: {
                            'Authorization': `Bearer ${self.authToken}`
                        }
                    }).then(res => {
                        self.isLoading = false;
                        this.toast.success(res.data.message);
                        self.fields.items[type].splice(index, 1);
                    }, res => {
                        self.isLoading = false;
                        this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                    });
                },
            });
        },
        sortItems(key) {
            let ids = this.fields.items[key].map((item) => {
                return {
                    id: item.id,
                    type: item.item_type,
                }
            });
            axios.put(`/api/v1/lms/career-path/${this.$props.careerPathId}/reorder`, {
                ids: ids
            },{
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {

            }, res => {
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        }
    }
}
</script>

<style scoped>

</style>
