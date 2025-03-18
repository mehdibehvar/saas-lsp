<template>
  <section class="transparent">
    <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
      <div
          v-for="(option, index) in data"
          :key="index"
          :class="[
          `col-xl-${option.size.small}`,
          `col-${option.size.large}`,
          'card-item'
        ]"
      >
        <div class="item active" :style="`--color-active: ${option.color}`">
          <i
              v-if="option.icon.name"
              :class="[option.icon.size, option.icon.name]"
              class="icon"
          ></i>
          <div class="text">
            <span class="title" v-if="option.title">{{ option.title }}</span>
            <component
                :is="resolveComponent(option.type)"
                :subtitles="option.subtitles"
                :key="index"
            ></component>
            <div class="overlay" v-if="option.overlay">{{ option.overlay }}</div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import {defineAsyncComponent} from 'vue';

export default {
  name: 'Card',
  props: {
    data: {
      type: Array,
      required: true,
      default: () => [],
    },
  },
  methods: {
    resolveComponent(type) {
      const components = {
        text: defineAsyncComponent(() => import('./cards/CardText.vue')),
        rate: defineAsyncComponent(() => import('./cards/CardRate.vue')),
        score: defineAsyncComponent(() => import('./cards/CardScore.vue')),
      };
      return components[type] || Text;
    },
  },
};
</script>