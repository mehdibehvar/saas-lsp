<template>
  <div id="timelines" class="padding-x">
    <div class="timeline-flow-parent" v-for="(option, index) in options">
      <div class="timeline-flow-heading">
        <span class="subtitle">{{ formatedDate(option.key) }}</span>
      </div>

      <div v-for="item in option.items" :class="['timeline-flow-row', item.class]"
           :style="{'--line-bg': `var(--${item.color}-30)`, '--bullet-bg': `var(--${item.color})`}">
        <div class="timeline-col w-fix gap-1">
          <small class="microtitle">
            <display-date :date="item.date" :key="index"></display-date>
          </small>
        </div>
        <div class="timeline" :class="item.icon"></div>
        <div class="timeline-col content">
          <span class="title md">{{ item.title }}</span>
          <div class="timeline-row lg-col">
            <span class="badge sm rounded bg-secondary-5 parent-success--bg-text" v-if="item.badge_name">
                <img class="avatar xs" :src="item.badge_image" :alt="item.badge_name">
                {{ item.badge_name }}
            </span>
            <div class="timeline-row justify-content-between flex-grow-1 lg-col">
              <small class="subtitle">{{ item.description }}</small>
              <div class="timeline-row flex-wrap lg-gap-sm">
                <span v-for="badge in item.badges" class='badge xs rounded text-white'
                      :style="{'background-color': `var(--${badge.color})!important`}">
                  <i v-if="badge.icon" :class='badge.icon'></i>
                  {{ badge.title }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import echo from "../../../../../assets/js/echo.js"
import displayDate from "./partials/DisplayDate.vue";
import moment from 'moment-jalaali'

export default {
  name: 'Timeline',
  props: {
    data: Object
  },
  components: {displayDate},
  data: function () {
    return {
      options: [],
    };
  },
  mounted() {
    this.options = this.sortData(this.options, this.data.data, 'key');

    let self = this
    echo.private(this.data.channel_name)
        .listen('.'+this.data.event_name, (data) => {
          let item = Object.values(data.data)[0];

          let isExist = false;
          self.options.map(function (option) {
            if (option.key === item.key) {
              isExist = true;
              option.items = self.sortData(option.items, item.items, 'date')
            }
          })

          if (!isExist) {
            this.options = this.sortData(this.options, [item], 'key');
          }
        });
  },
  beforeDestroy() {
    echo.leaveChannel('test');
  },
  methods: {
    sortData(data, items, sortByKey) {
      if (data === undefined) {
        return
      }

      data.push(...items);

      data.sort((a, b) => b[sortByKey] - a[sortByKey]);

      return data;
    },
    formatedDate(date) {
      date = moment(date, 'YYYYMMDD')

      let formatedDate = date.format('LL')

      if (moment().diff(date, 'days') === 0) {
        return 'امروز '+formatedDate
      }
      if (moment().diff(date, 'days') === 1) {
        return 'دیروز '+formatedDate
      }
      return formatedDate
    }
  }
}
</script>

<style scoped>

</style>