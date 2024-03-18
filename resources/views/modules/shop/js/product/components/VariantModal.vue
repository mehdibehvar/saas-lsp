<template>
    <div class="modal stable" id="variant-modal">
        <div class="card ajax-form">
            <div class="header text-primary">
                <i class="icon si-plus-square"></i>
                <span v-if="state.actionForm === 'create'" class="truncate"
                >افزودن قیمت بر اساس {{ state.attribute?.name_fa }}</span
                >
                <span v-else class="truncate"
                >ویرایش قیمت بر اساس {{ state.attribute?.name_fa }}</span
                >
                <i class="close si-cross-r" @click="hideModal"></i>
            </div>
            <div>
                <div class="row">
                    <div class="col-lg-6" v-if="state.actionForm === 'create'">
                        <div class="input-group">
                            <label>{{ state.attribute?.name_fa }}</label>
                            <select
                                v-model="state.fields.attribute_value_id"
                                class="select-js-type"
                            >
                                <template
                                    v-for="value in state.attribute_values"
                                >
                                    <option :value="value.id">
                                        {{ value.value_fa }} |
                                        {{ value.value_en }}
                                    </option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>قیمت اصلی</label>
                            <vue-number
                                v-model="state.fields.price.main"
                                v-bind="numberFormatConfig"
                            ></vue-number>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>قیمت با تخفیف</label>
                            <vue-number
                                v-model="state.fields.price_percent.main"
                                v-bind="numberFormatConfig"
                            ></vue-number>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>موجودی</label>
                            <input
                                type="number"
                                name="title"
                                v-model="state.fields.inventory"
                            />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>حداقل خرید</label>
                            <input
                                type="number"
                                name="title"
                                v-model="state.fields.min_buy"
                            />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>حداکثر خرید</label>
                            <input
                                type="number"
                                name="title"
                                v-model="state.fields.max_buy"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer">
                <button @click="store" class="btn-primary px-5 me-auto">
                    ذخیره
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import {
    ref,
    reactive,
    onMounted,
    defineEmits,
    defineExpose,
    nextTick,
} from "vue";
import {component as VueNumber} from "@coders-tm/vue-number-format";

const numberFormatConfig = ref({
    precision: 0,
});
const state = reactive({
    actionForm: "create",
    attribute: {},
    attribute_values: [],
    currentIndex: undefined,
    fields: {
        attribute_id: "",
        attribute_value_id: "",
        price: {
            main: 0,
        },
        price_percent: {
            main: 0,
        },
        min_buy: 1,
        max_buy: 1,
        inventory: 1,
        value: {},
    },
});
const emit = defineEmits(["variantStored", "variantUpdate"]);

const store = () => {
    const modal = document.getElementById("variant-modal");
    let data = state.fields;
    if (state.actionForm === "create") {
        data.value = state.attribute_values.find(
            (value) => value.id === state.fields.attribute_value_id
        );
        emit("variantStored", data);
    } else {
        emit("variantUpdate", {index: state.currentIndex, data});
    }

    modal.style.display = "none";
};

const show = (attribute) => {
    const modal = document.getElementById("variant-modal");
    if (modal.classList.contains("show")) {
        modal.classList.remove("show");
    }
    modal.classList.add("show");
    modal.style.display = "flex";

    state.attribute_values = attribute.values;
    state.attribute = attribute;
    state.fields.attribute_id = attribute.id;
};

const hideModal = () => {
    const modal = document.getElementById("variant-modal");
    modal.style.display = "none";
};

const forceRender = async () => {
    Object.assign(state, initialState());
    await nextTick();
};

const assignEditFields = (fields, index, attribute) => {
    show(attribute);
    state.actionForm = "edit";
    Object.assign(state.fields, fields);
    state.currentIndex = index;
};

const initialState = () => ({
    numberFormatConfig: {
        precision: 0,
    },
    actionForm: "create",
    attribute: {},
    attribute_values: [],
    currentIndex: undefined,
    fields: {
        attribute_id: "",
        attribute_value_id: "",
        price: {
            main: 0,
        },
        price_percent: {
            main: 0,
        },
        min_buy: 1,
        max_buy: 1,
        inventory: 1,
        value: {},
    },
});

onMounted(() => {
    const modal = document.getElementById("variant-modal");
    modal.style.display = "none";
});
defineExpose({forceRender, show, assignEditFields});
</script>
