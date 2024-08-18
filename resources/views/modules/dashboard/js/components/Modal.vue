<template>
  <div class="modal stable" :class="{ show: showModal }" v-if="showModal">
    <div class="card">
      <div class="header">
        <span>{{ data.header_title }}</span>
        <i class="close si-cross-r" @click="close"></i>
      </div>
      <div>
        <div class="row" v-for="item in data.items">
          <div class="col-6">
            {{ item.key }}
          </div>
          <div class="col-6">
            <template v-if="item.type === 'text'">
              <span class="fa-number">{{ item.value }}</span>
            </template>
            <star-rate
              v-if="item.type === 'rate'"
              :rate="item.value"
            ></star-rate>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import StarRate from './partials/StarRate.vue';

export default {
  name: 'Modal',
  components: { StarRate },
  props: {
    showModal: Boolean,
    data: Object,
  },
  updated() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()));
    });
  },
  methods: {
    close() {
      this.$emit('close', false);
    },
  },
};
</script>

<style scoped></style>
