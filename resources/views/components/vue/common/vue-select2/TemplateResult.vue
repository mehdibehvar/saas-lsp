
<script setup>
const props = defineProps({
  result: {
    type: Object,
    required: true,
  },
});
onMounted(() => {
  console.log(result);
});
</script>

  <template>
    <div class="select2-template with-icon">
      <template v-if="result.icon">
        <img
          :src="result.icon.url"
          alt=""
          style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"
        />
      </template>
      <span class="title">{{ result.text }}</span>
    </div>
  </template>
  
 
  <style scoped>
  /* Add additional styling if needed */
  </style>
  