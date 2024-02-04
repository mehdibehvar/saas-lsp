<template>
    <div class="modal stable" id="variant-modal">
        <div class="card ajax-form">
            <div class="header text-primary">
                <i class="icon si-plus-square"></i>
                <span v-if="actionForm === 'create'" class="truncate">
                افزودن قیمت بر اساس {{ attribute?.name_fa }}</span>
                <span v-else class="truncate">
                ویرایش قیمت بر اساس {{ attribute?.name_fa }}</span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="row">
                    <div class="col-lg-6" v-if="actionForm==='create'">
                        <div class="input-group">
                            <label>{{attribute?.name_fa}}</label>
                            <select v-model="fields.attribute_value_id" class="select-js-type">
                                <template v-for="value in attribute_values">
                                    <option :value="value.id">{{ value.value_fa }} | {{ value.value_en }}</option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>قیمت اصلی</label>
                            <vue-number @input:model-value="equalToPricePercent" v-model="fields.price" v-bind="numberFormatConfig"></vue-number>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>قیمت با تخفیف</label>
                            <vue-number v-model="fields.price_percent" v-bind="numberFormatConfig"></vue-number>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>موجودی</label>
                            <input type="number" name="title" v-model="fields.inventory">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>حداقل خرید</label>
                            <input type="number" name="title" v-model="fields.min_buy">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>حداکثر خرید</label>
                            <input type="number" name="title" v-model="fields.max_buy">
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer">
                <button @click="store()" class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>

</template>

<script>
import {component as VueNumber} from '@coders-tm/vue-number-format'
export default {
    components: {
        VueNumber,
    },
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                numberFormatConfig: {
                    precision: 0
                },
                actionForm: 'create',
                attribute: {},
                attribute_values: [],
                currentIndex: undefined,
                fields: {
                    attribute_id: '',
                    attribute_value_id: '',
                    price: 0,
                    price_percent: 0,
                    min_buy: 1,
                    max_buy: 1,
                    inventory: 1,
                    value: {},
                }
            }
        },
        store() {
            let modal = $('#variant-modal');
            let parentVariants = this.$parent.$data.fields.variants;
            let data = this.fields;
            if (this.actionForm === 'create') {
                data.value = this.attribute_values.find(value => value.id === this.fields.attribute_value_id);
                parentVariants.push(data);
            } else {
                parentVariants[this.currentIndex] = data;
            }
            modal.hide();
        },
        show(attribute) {
            let modal = $('#variant-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
            this.attribute_values = attribute['values'];
            this.attribute = attribute;
            this.fields.attribute_id = attribute.id;
        },
        async forceRender() {
            Object.assign(this.$data, this.initialState());
            await this.$nextTick();
        },
        assignEditFields(fields, index, attribute) {
            this.show(attribute);
            this.actionForm = 'edit';
            Object.assign(this.$data.fields, fields);
            this.currentIndex = index;
        },
        equalToPricePercent(value){
            this.fields.price_percent = value;
        }
    },
}
</script>

<style scoped>

</style>
