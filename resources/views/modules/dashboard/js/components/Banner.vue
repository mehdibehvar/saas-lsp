<template>
  <section v-if="data.length === 1">
    <a v-for="option in data" :href="option.href ?? '#'">
      <img :src="option.src" :alt="option.alt" />
    </a>
  </section>

  <div v-else class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide" v-for="option in data">
        <a :href="option.href ?? '#'">
          <img :src="option.src" :alt="option.alt" />
        </a>
      </div>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</template>

<script>
export default {
  name: 'Banner',
  props: {
    data: Array,
  },
  data: function () {
    return {
      options: {},
    };
  },
};
</script>

<style scoped>
.swiper {
  width: 100%;
  height: 100%;
}

.swiper-slide {
  text-align: center;
  font-size: 18px;
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
}

.swiper-slide img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: var(--base-radius);
}
</style>
