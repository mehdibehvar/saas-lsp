<template>
    <section>
        <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
                   :color="'#2196f3'"/>
        <div class="header p-0 card-info sticky-header">
            <div class="item active">
                <i class="icon si-box"></i>
                <div class="text">
                    <span class="title">افزودن کاندیدا</span>
                </div>
            </div>
        </div>
        <div class="content padding">
            <div class="row justify-content-center">
                <div class="col-lg-12 padding-y">
                    <form class="row align-items-center">
                        <div class="col-12">
                            <div class="input-group">
                                <label>عنوان کاندیدا</label>
                                <input type="text" name="title" v-model="fields.title">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group">
                                <label>نوع</label>
                                <select @change="changeEntity" class="select2" v-model="fields.entity_type">
                                    <template v-for="type in candidateType">
                                        <option :value="type.namespace">{{ type.name }}</option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group">
                                <label>انتخاب محصول</label>
                                <AutoComplete
                                    dir="rtl"
                                    :option-label="entityLabelOption"
                                    v-model="selectedEntityId"
                                    @item-select="selectEntityId"
                                    :suggestions="entityIds"
                                    @complete="searchEntity"
                                    class="w-100"/>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group">
                                <label>لینک ویدیو معرفی</label>
                                <input type="text" name="title" class="ltr" v-model="fields.video" placeholder="url">
                            </div>
                        </div>
                        <div v-if="candidate" class="col-12">
                            <VueCkeditor  :entity-id="candidate.id" entity-type="survey_candidates"
                            @update:description="updateDescription"></VueCkeditor>
                        </div>
                        <div v-else class="col-12">
                            <VueCkeditor   :unique-id="uniqueId"
                            @update:description="updateDescription"></VueCkeditor>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="line-separator">
                                    <div class="ms-2"><i class="si-mic-r fs-29 position-relative top-pos-4"></i></div>
                                    توصیه‌های صوتی
                                </div>
                            </div>
                            <div class="col-12 mx-0">
                                <div class="list-row-simple mx-0 row">
                                    <div class="col-lg-6 pe-0">
                                        <div class="input-group">
                                            <label class="min-w-fit">آدرس فایل صوتی</label>
                                            <input v-model="voice_url" type="text" class="ltr" placeholder="ltr">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="input-group">
                                            <label class="min-w-fit">کاربر</label>
                                            <AutoComplete
                                                dir="rtl"
                                                option-label="display_name"
                                                v-model="user_id"
                                                :suggestions="users"
                                                @complete="searchUser"
                                                class="w-100"/>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 ps-0">
                                        <a @click="addCustomVoice()" class="w-100 btn-success">
                                            افزودن
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="list-row sm">
                                    <div class="content" v-for="(voice,index) in fields.custom_voices">
                                        <div class="scrollable">
                                            <div class="list-col full">
                                                <span class="title">{{ voice.user.display_name }}</span>
                                            </div>
                                        </div>
                                        <a @click="deleteCustomVoice(index)" target="_blank"
                                           class="row-icon btn-circle sm si-trash"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-4 me-auto">
                            <button @click.prevent="save()" class="btn-primary w-100">ذخیره و ارسال</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import {editor, editorConfig} from "@/../assets/js/plugins/ckeditor/init-ckeditor";
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import AutoComplete from "primevue/autocomplete";
import VueCkeditor from "../../../../components/vue/common/VueCkeditor.vue";

export default {
    components: {
        AutoComplete,VueCkeditor,
        'v-loading': Loading,
    },
    props: {
        actionForm: String,
        candidate: Object,
        candidateType: Object,
        selectedEntity: Object,
        uniqueId:String
    },
    data() {
        return {
            editor,
            editorConfig,
            hideAddVoice: true,
            isLoading: false,
            voice_url: '',
            user_id: '',
            users :[],
            entities: [],
            entityIds: [],
            entityLabelOption: '',
            selectedEntityId: null,
            fields: {
                title: '',
                video: '',
                content: '',
                custom_voices: [],
                entity_type: '',
                entity_id: '',
            }
        }
    },
    mounted() {
        console.log(this.$props.candidateType);
        
        if (this.$props.actionForm === 'update') {
            this.fields = this.$props.candidate;
            this.changeEntity();
            this.selectedEntityId = this.$props.selectedEntity;
        } else {
            this.fields.entity_type = this.$props.candidateType[0].namespace;
            this.entityLabelOption = this.$props.candidateType[0].label;
        }
    },
    methods: {
        save() {
            this.isLoading = true;
            // updating...
            if (this.$props.actionForm === 'update' && this.$props.candidate) {
                axios.post(`/survey/candidate/${this.fields.id}/update`, {...this.fields}).then((res) => {
                    this.toast.success(res.data.message)
                    this.isLoading = false;
                    window.location.href = '/survey/candidate/list'
                }).catch((res) => {
                    if (res.response.data.status === 422) {
                        let messages = res.response.data.message;
                        for (const index in messages) {
                            this.toast.error(messages[index][0]);
                        }
                    } else {
                        this.toast.error('خطایی رخ داده است');
                    }
                    this.isLoading = false;
                })

                return;
            }
            // inserting...
            axios.post('/survey/candidate/create', {...this.fields}).then((res) => {
                this.toast.success(res.data.message)
                this.isLoading = false;
                window.location.href = '/survey/candidate/list'
            }).catch((res) => {
                if (res.response.data.status === 422) {
                    let messages = res.response.data.message;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
                this.isLoading = false;
            })
        },
        addCustomVoice() {
            if (this.user_id !== undefined && this.voice_url.length > 0) {
                this.fields.custom_voices.push({
                    url: this.voice_url,
                    user: this.user_id
                })
                this.voice_url = "";
                this.user_id = undefined;
            }
        },
        deleteCustomVoice(index) {
            this.fields.custom_voices.splice(index, 1)
        },
        searchEntity(event) {
            let self = this;
            let query = event.query;
            let type = this.$props.candidateType.find(c => c.namespace === self.fields.entity_type);
            axios.get(type.route + `?s=${query}`).then(res => {
                self.entityIds = res.data.data.products.data;
            }, res => {
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        },
        searchUser(event) {
            let self = this;
            let query = event.query;
            axios.get(route('core.user.getForSelect', {s: query})).then(res => {
                  self.users = res.data.data.data.data;
            }, res => {
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        },
        selectEntityId() {
            this.fields.entity_id = this.selectedEntityId.id;
        },
        changeEntity() {
            let self = this;
            let type = this.$props.candidateType.find(c => c.namespace === self.fields.entity_type);
            this.entityLabelOption = type.label;
            self.entityIds = [];
            self.selectedEntityId = null;
            self.fields.entity_id = null;
        },
        updateDescription(newDescription) {
            this.fields.content = newDescription;            
        }
    }
}
</script>

<style scoped>

</style>
