<template>
  <div class="d-flex align-items-center gap-2">
    <span class="fa-number title text-secondary"
      >{{ totalRate }} / {{ rate }}</span
    >
    <ul class="rating-score ltr" :data-rating="roundRate(rate)">
      <li class="rating-score-item"></li>
      <li class="rating-score-item"></li>
      <li class="rating-score-item"></li>
      <li class="rating-score-item"></li>
      <li class="rating-score-item"></li>
    </ul>
  </div>
</template>

<script>
export default {
  name: 'StarRate',
  props: {
    rate: Number | String,
    totalRate: {
      type: Number,
      default: 5,
    },
  },
  methods: {
    roundRate(rating) {
      return (Math.floor(rating) + Math.ceil(rating)) / 2;
    },
  },
};
</script>

<style scoped>
.rating-score > .rating-score-item {
  display: inline-block;
}

.rating-score > .rating-score-item:after {
  font-family: 'sl-icon';
  font-size: 1.5em;
  color: #fca120;
}

.rating-score[data-rating='1'] > .rating-score-item:nth-child(-n + 1):after,
.rating-score[data-rating='2'] > .rating-score-item:nth-child(-n + 2):after,
.rating-score[data-rating='3'] > .rating-score-item:nth-child(-n + 3):after,
.rating-score[data-rating='4'] > .rating-score-item:nth-child(-n + 4):after,
.rating-score[data-rating='5'] > .rating-score-item:nth-child(-n + 5):after,
.rating-score[data-rating='0.5'] > .rating-score-item:nth-child(-n + 0):after,
.rating-score[data-rating='1.5'] > .rating-score-item:nth-child(-n + 1):after,
.rating-score[data-rating='2.5'] > .rating-score-item:nth-child(-n + 2):after,
.rating-score[data-rating='3.5'] > .rating-score-item:nth-child(-n + 3):after,
.rating-score[data-rating='4.5'] > .rating-score-item:nth-child(-n + 4):after {
  content: '\eac3';
}

.rating-score[data-rating='0.5'] > .rating-score-item:nth-child(1):after,
.rating-score[data-rating='1.5'] > .rating-score-item:nth-child(2):after,
.rating-score[data-rating='2.5'] > .rating-score-item:nth-child(3):after,
.rating-score[data-rating='3.5'] > .rating-score-item:nth-child(4):after,
.rating-score[data-rating='4.5'] > .rating-score-item:nth-child(5):after {
  content: '\eac2';
}

.rating-score > .rating-score-item:after {
  content: '\ed57';
}

.rating-score {
  display: inline-flex;
  flex-direction: row;
  align-items: flex-start;
  margin: 0;
  padding: 0;
}
</style>
