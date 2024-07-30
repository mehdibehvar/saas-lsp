<template>
    <div class="modal stable" id="item-modal">
        <div class="card ajax-form">
            <div class="header text-primary">
                <i class="icon si-plus-square"></i>
                <span class="truncate">
                ویرایش جلسه:
            <span class="text-secondary">{{ fields.title }}</span>
            </span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="input-group">
                    <label>عنوان آیتم</label>
                    <input type="text" name="title" v-model="fields.title">
                </div>
                <div class="editor-box">
                              <VueCkeditor v-show="showEditor" :entity-id="productId" entity-type="lms_products"
                              @update:description="updateDescription"></VueCkeditor>
                </div>
                <label>
                    <input :true-value="1" :false-value="0" type="checkbox" class="switch" v-model="fields.is_demo">
                    نمایش به صورت دمو و رایگان
                </label>
            </div>
            <div class="footer">
                <button @click="store()" class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>

</template>

<script>
import VueCkeditor from "../../../../../../components/vue/common/VueCkeditor.vue";

export default {
    props: {
        productId: String,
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
                showEditor: false,
                actionForm: 'create',
                wrapperIndex: 0,
                itemIndex: 0,
                fields: {
                    title: '',
                    description: '',
                    is_demo: 0,
                }
            }
        },
        store() {
            let self = this;
            let modal = $('#item-modal');
            let parentData = self.$parent.$data;
            parentData.isLoading = true;
            axios.put(`/api/v1/lms/product-item/${self.fields.id}/update`, {...this.fields}, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then((res) => {
                let productItem = res.data.data.product_item;
                parentData.isLoading = false;
                parentData
                    .fields
                    .items[self.wrapperIndex]
                    .items[self.itemIndex] = productItem;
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
        show() {
            let modal = $('#item-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        async forceRender() {
            Object.assign(this.$data, this.initialState());
            await this.$nextTick();
            this.showEditor = true;
        },
        assignEditFields(fields, wrapperIndex, itemIndex) {
            this.show();
            this.actionForm = 'edit';
            Object.assign(this.$data.fields, fields);
            this.wrapperIndex = wrapperIndex;
            this.itemIndex = itemIndex;
        },
        updateDescription(newDescription) {
            this.fields.description = newDescription;
        },
    }
}
</script>

<style scoped>
.editor-box {
    direction: ltr;
}

:deep(.ck-editor__editable_inline) {
    min-height: 200px;
}
</style>
