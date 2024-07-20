<template>
    <div class="modal stable" id="chapter-modal">
        <div class="card">
            <input type="hidden" name="type" value="1">
            <div class="header text-primary" v-if="fields.title !== ''">
                <i class="icon si-edit-3"></i>
                <span class="truncate">
                    ویرایش سرفصل:
                    <span class="text-secondary">{{ fields.title }}</span>
                </span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="header text-primary" v-else>
                <i class="icon si-plus-square"></i>
                افزودن سرفصل
                <i class="close si-cross-r"></i>
            </div>


            <div>
                <div class="input-group">
                    <label>عنوان</label>
                    <input type="text" v-model="fields.title" name="title">
                </div>
                <div class="editor-box">
                    <VueCkeditor v-show="showEditor" :entity-id="productId" entity-type="lms_products"
                        @update:description="updateDescription"></VueCkeditor>
                    <!-- <ckeditor dir="rtl" v-if="showEditor" :editor="editor"
                              v-model="fields.description"
                              :config="editorConfig"></ckeditor> -->
                </div>
            </div>
            <div class="footer">
                <button @click="store()" class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>
</template>

<script>
import { editor, editorConfig } from "@/../assets/js/plugins/ckeditor/init-ckeditor";
import VueCkeditor from "../../../../../../components/vue/common/VueCkeditor.vue";

export default {
    props: {
        productId: Number,
    },
    components: {
        VueCkeditor,
  },
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                editor,
                editorConfig,
                actionForm: 'create',
                showEditor: false,
                wrapperIndex: 0,
                fields: {
                    title: '',
                    description: 'null',
                    type: 1,
                }
            }
        },
        show() {
            let modal = $('#chapter-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        store() {
            let self = this;
            let modal = $('#chapter-modal');
            let parentData = self.$parent.$data;
            parentData.isLoading = true;
            if (this.actionForm === 'edit') {
                axios.put(`/api/v1/lms/product-item/${self.fields.id}/update`, { ...this.fields }, {
                    headers: {
                        'Authorization': `Bearer ${parentData.authToken}`
                    }
                }).then((res) => {
                    let productItem = res.data.data.product_item;
                    parentData.isLoading = false;
                    parentData.fields.items[self.wrapperIndex].title = productItem.title;
                    parentData.fields.items[self.wrapperIndex].description = productItem.description;
                    modal.hide();
                }, res => {
                    parentData.isLoading = false;
                    if (res.response.status === 422) {
                        let messages = res.response.data.data;
                        for (const index in messages) {
                            this.toast.error(messages[index][0]);
                        }
                    } else {
                        this.toast.error('خطایی رخ داده است');
                    }
                })
                return;
            }


            axios.post(`/api/v1/lms/product/${self.$parent.$props.productId}/chapter`, { ...this.fields }, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then(res => {
                parentData.isLoading = false;
                let items = parentData.fields.items.at(-1);
                if (items === undefined) {
                    parentData.fields.items = [];
                }
                parentData.fields.items.push(res.data.data.product_item);
                modal.hide();
            }, res => {
                parentData.isLoading = false;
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
        async forceRender() {
            Object.assign(this.$data, this.initialState());
            await this.$nextTick();
            this.showEditor = true;
        },
        assignEditFields(fields, wrapperIndex) {
            this.show();
            this.actionForm = 'edit';
            Object.assign(this.$data.fields, fields);
            this.wrapperIndex = wrapperIndex;
        },
        updateDescription(newDescription) {
            this.fields.description = newDescription;
            console.log(this.fields);
        },
    }
}
</script>

<style scoped>
.editor-box {
    direction: ltr;
}
</style>
