<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import $ from 'jquery';
import {useVSelect2} from './useVselect2';

const props = defineProps({
  selectedValue: null,
  ajaxUrl: {
    type: String,
    default: null,
  },
  options: Array,
  template: {
    default: 'default',
    type: String,
  },
  multiple: {
    default: false,
    type: Boolean,
  },
  class: {
    default: 'select2',
    type: String,
  },
  placeholder: {
    default: 'انتخاب کنید',
    type: String,
  },
  dataPath: {
    default: 'result',
    type: String,
  },
  selectionCssClass: {
    default: '',
    type: String,
  },
  dropdownCssClass: {
    default: '',
    type: String,
  },
});

const emit = defineEmits(['update:value']);
const select = ref(null);

const { proccessResult, optionsList, vSelect2Templates } = useVSelect2();
const setInitialValue=(selectedValue)=> {  
  if (props.ajaxUrl) {
    // $(select.value).val(selectedValue.id).trigger('change');

    // Handle AJAX case: Add the selected option if it's not already loaded
    const newOption = new Option(selectedValue.title, selectedValue.id, true, true);
    $(select.value).append(newOption);
  } else if (props.options) {
    // Handle static options: Just set the value
    $(select.value).val(selectedValue.id);
  }
}
onMounted(() => {
  // Initialize Select2
  const templateData = vSelect2Templates[props.template];

  $(select.value)
    .select2({
      placeholder: props.placeholder,
      allowClear: false,
      multiple: props.multiple,
      templateResult: templateData.template,
      templateSelection: templateData.selection,
      selectionCssClass: props.selectionCssClass,
      dropdownCssClass: props.selectionCssClass,
      escapeMarkup: (markup) => markup, // Disable HTML escaping
      ajax: props.ajaxUrl
        ? {
            url: props.ajaxUrl,
            dataType: 'json',
            delay: 250, // Delay for debounce
            data: (params) => ({
              s: params.term, // Search query parameter
            }),
            processResults: (data) =>proccessResult(data,props.dataPath),
            cache: true,
          }
        : null,
      data: props.ajaxUrl ? undefined : props.options, // Use static options if no ajaxUrl
    })
    .on('change', () => {
      const val = $(select.value).val(); 
      emit('update:value', val);
    });

  // Sync initial value
  if (props.selectedValue) {    
    setInitialValue(props.selectedValue);
  }
});
onUnmounted(() => {
  $(select.value).select2('destroy');
});

</script>

<template>
  <select
    ref="select"
    :class="class"
     class="select2 select2-standard"
    :multiple="multiple"
  >
    <slot></slot>
  </select>
</template>


