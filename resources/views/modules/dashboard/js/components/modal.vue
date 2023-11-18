<template>
  <div class="modal stable" :class="{show: showModal}" v-if="showModal">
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
            <template v-if="item.type === 'rate'">
              <ul class="rating-score" :data-rating="roundRate(item.value)">
                <li class="rating-score-item"></li>
                <li class="rating-score-item"></li>
                <li class="rating-score-item"></li>
                <li class="rating-score-item"></li>
                <li class="rating-score-item"></li>
              </ul>
              <span class="fa-number">5 / {{ item.value }}</span>
            </template>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  name: 'Modal',
  props: {
    showModal: Boolean,
    data: Object
  },
  updated() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()))
    });
  },
  methods: {
    close() {
      this.$emit('close', false);
    },
    roundRate(rating) {
      return (Math.floor(rating * 2) / 2)
    }
  },
}
</script>

<style scoped>
.rating-score > .rating-score-item {
  display: inline-block;
}

.rating-score > .rating-score-item:after {
  font-family: "sl-icon";
  font-size: 1.5em;
  color: #FFC600;
}

.rating-score[data-rating="1"] > .rating-score-item:nth-child(-n + 1):after,
.rating-score[data-rating="2"] > .rating-score-item:nth-child(-n + 2):after,
.rating-score[data-rating="3"] > .rating-score-item:nth-child(-n + 3):after,
.rating-score[data-rating="4"] > .rating-score-item:nth-child(-n + 4):after,
.rating-score[data-rating="5"] > .rating-score-item:nth-child(-n + 5):after,
.rating-score[data-rating="0.5"] > .rating-score-item:nth-child(-n + 0):after,
.rating-score[data-rating="1.5"] > .rating-score-item:nth-child(-n + 1):after,
.rating-score[data-rating="2.5"] > .rating-score-item:nth-child(-n + 2):after,
.rating-score[data-rating="3.5"] > .rating-score-item:nth-child(-n + 3):after,
.rating-score[data-rating="4.5"] > .rating-score-item:nth-child(-n + 4):after {
  content: "\eac3";
}

.rating-score[data-rating="0.5"] > .rating-score-item:nth-child(1):after,
.rating-score[data-rating="1.5"] > .rating-score-item:nth-child(2):after,
.rating-score[data-rating="2.5"] > .rating-score-item:nth-child(3):after,
.rating-score[data-rating="3.5"] > .rating-score-item:nth-child(4):after,
.rating-score[data-rating="4.5"] > .rating-score-item:nth-child(5):after {
  content: "\eac2";
}

.rating-score > .rating-score-item:after {
  content: "\ed57";
}

.rating-score {
  display: inline-flex;
  flex-direction: row;
  align-items: flex-start;
  margin: 0;
  padding: 0;
}

</style>