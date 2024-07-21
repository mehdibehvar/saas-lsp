<template>
    <div class="modal stable" id="kata-modal">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                آزمون پایانی
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="input">
                    <input type="text" v-model="fields.title" name="title">
                    <label>عنوان را وارد کنید</label>
                </div>
                <div class="input-group">
                    <label>آیتم های آزمون</label>
                    <MultiSelect v-model="fields.certification_items" :options="assessment_types"
                                 optionLabel="persian_label"
                                 optionValue="id" class="w-full md:w-20rem"/>
                </div>
                <div class="editor-box">
                              <VueCkeditor v-show="showEditor" :entity-id="productId" entity-type="lms_products"
                              @update:description="updateDescription"></VueCkeditor>
                </div>
            </div>
            <div class="footer">
                <button @click="save()" class="btn-primary px-5 me-auto">افزودن</button>
            </div>
        </div>
    </div>

</template>

<script>
import VueCkeditor from "../../../../../../components/vue/common/VueCkeditor.vue";
import MultiSelect from 'primevue/multiselect';

export default {
    props: {
        productId: String,
    },
    components: {
        MultiSelect,
        VueCkeditor,
    },
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                actionForm: 'create',
                showEditor: false,
                assessment_types: [],
                fields: {
                    title: '',
                    description: '',
                    certification_items: [],
                    type: 11,
                }
            }
        },
        show() {
            let modal = $('#kata-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        save() {
            let self = this;
            let modal = $('#kata-modal');
            let parentData = self.$parent.$data;
            parentData.isLoading = true;
            axios.post(`/api/v1/lms/product/${self.$parent.$props.productId}/assessment`, {...this.fields}, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then(res => {
                let item = res.data.data;
                parentData.isLoading = false;
                this.toast.success(res.data.message);
                parentData.fields.items.push(item);
                modal.hide();
            }, res => {
                parentData.isLoading = false;
                if (res.response.status === 422) {
                    let messages = res.response.data.data;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                }
            })
        },
        async forceRender() {
            Object.assign(this.$data, this.initialState());
            await this.$nextTick();
            this.showEditor = true;
            this.assessment_types = this.$parent.$data.fields.assessment_types;
        },
        updateDescription(newDescription) {
            this.fields.description = newDescription;
        },
    }
}
</script>

<style>
.p-multiselect-panel.p-component {
    z-index: 10000000000000 !important;
}
</style>
<style scoped>
:deep(.ck-editor__editable_inline) {
    min-height: 200px;
}
</style>
