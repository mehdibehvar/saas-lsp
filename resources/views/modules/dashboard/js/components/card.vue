<template>
  <section class="transparent">
    <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
      <div v-for="option in data" :class="['col-xl-'+option.size.small, 'col-'+option.size.large]">
        <div class="item active" :style="dynamicStyles(option.color)">
          <i class="icon" :class="[option.icon.size, option.icon.name]"></i>
          <div class="text">
            <span class="title fa-number">{{ option.title }}</span>
            <div class="subtitle">
              <span class="fa-number" v-for="(subtitle, index) in option.subtitles">
                {{ subtitle }} {{ option.subtitles.length - 1 !== index ? ', ' : '' }}
              </span>
            </div>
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
export default {
  name: 'Card',
  props: {
    data: Array
  },
  data: function () {
    return {
      options: []
    };
  },
  methods: {
    dynamicStyles(color) {
      return {
        '--color-active': 'var(--' + color + ')',
      };
    },
  },
}
</script>

<style scoped>

</style>