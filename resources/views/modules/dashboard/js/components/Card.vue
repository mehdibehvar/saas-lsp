<template>
  <section class="transparent">
    <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
      <div
        v-for="(option, index) in data"
        :class="['col-xl-' + option.size.small, 'col-' + option.size.large]"
      >
        <div class="item active" :style="'--color-active: ' + option.color">
          <i class="icon" :class="[option.icon.size, option.icon.name]"></i>
          <div class="text">
            <span class="title fa-number" v-if="option.title">{{
              option.title
            }}</span>
            <component
              :is="option.type"
              :subtitles="option.subtitles"
              :key="index"
            ></component>
            <div class="overlay fa-number" v-if="option.overlay">
              {{ option.overlay }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import Text from './cards/CardText.vue';
import Rate from './cards/CardRate.vue';
import Score from './cards/CardScore.vue';

export default {
  name: 'Card',
  props: {
    data: Array,
  },
  components: {
    Text,
    Rate,
    Score,
  },
};
</script>

<style scoped></style>
