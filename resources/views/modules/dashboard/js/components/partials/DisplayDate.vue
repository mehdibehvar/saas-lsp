<template>
  <p>{{ formattedDate }}</p>
</template>

<script>
import moment from "moment-jalaali";

export default {
  props: {
    date: {
      type: Number,
      required: true
    }
  },
  data() {
    return {
      intervalId: null,
      formattedDate: null
    };
  },
  mounted() {
    this.updateFormattedDate();
    this.intervalId = setInterval(() => {
      this.updateFormattedDate();
    }, 1000);
  },
  beforeDestroy() {
    if (this.intervalId) {
      clearInterval(this.intervalId);
    }
  },
  methods: {
    updateFormattedDate() {
      let date = moment.unix(this.date);

      if (moment().diff(date, 'days') < 2) {
        if (moment().diff(date, 'seconds') < 60) {
          this.formattedDate = 'الان'
          return
        }
        this.formattedDate = date.fromNow();
      } else {
        this.formattedDate = date.format('jD jMMMM');
      }
    }
  }
};
</script>
