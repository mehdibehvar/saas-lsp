<template>
  <template v-if="isObject(cell)">
    <div v-if="cell.type === 'avatar'">
      <img
          class="avatar lg"
          :src="cell.url || ''"
          :alt="cell.tooltip || ''"
          :title="cell.tooltip"
          loading="lazy"
      >
      <span>{{ cell.title || '' }}</span>
    </div>
    <span v-else-if="cell.type === 'tooltip'" :title="cell.tooltip">{{ cell.text || '' }}</span>
    <span
        v-else-if="cell.type === 'ajax'"
        @click="$emit('load-modal', cell.url)"
        class="cursor-pointer"
    >
      <i v-if="cell.icon" :class="cell.icon" class="icon"></i>
      <span v-if="cell.text">{{ cell.text }}</span>
    </span>
    <a
        v-else-if="cell.type === 'redirect'"
        :href="cell.url || '#'"
        target="_blank"
        class="btn-light-primary sm"
    >
      <i v-if="cell.icon" :class="cell.icon"></i>
      <span v-if="cell.text">{{ cell.text }}</span>
    </a>
  </template>
  <span v-else class="d-block">
    {{ cell }}
  </span>
</template>

<script>
export default {
  name: 'TableCell',
  props: {
    cell: { type: [Object, String, Number], required: true },
  },
  emits: ['load-modal'],
  methods: {
    isObject(value) {
      return value && typeof value === 'object' && !Array.isArray(value);
    },
  },
};
</script>