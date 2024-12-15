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
          <div class="timeline-row justify-content-between flex-grow-1 lg-col">
            <div>
              <span class="title md d-block">{{ item.title }}</span>
              <small class="subtitle d-block">{{ item.description }}</small>
            </div>
            <div style="justify-items: flex-end;">
              <span class="badge sm rounded bg-secondary-5 parent-success--bg-text" v-if="item.user_name">
                <img class="avatar xs" :src="item.user_image" :alt="item.user_name">
                {{ item.user_name }}
              </span>
              <div class="d-flex flex-wrap lg-gap-sm justify-content-end mt-2 tag-content">
                <template v-for="badge in item.badges">
                  <span v-if="badge.type === 'badge'" class='tag xs text-white px-3'
                        :style="{'background-color': `var(--${badge.color})!important`}">
                    <i v-if="badge.icon" :class='badge.icon'></i>
                    {{ badge.title }}
                  </span>
                  <span v-if="badge.type === 'avatarBadge'"
                        :data-tooltip="badge.title"
                        class="d-flex tag xs px-3"
                        :style="{'background-color': `var(--${badge.color})!important`}">
                    <img class="avatar xs" :src="badge.url" :alt="badge.title">
                  </span>
                </template>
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
        .listen('.' + this.data.event_name, (data) => {
          if (data.data && data.data.length === 0) {
            return
          }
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
        return 'امروز ' + formatedDate
      }
      if (moment().diff(date, 'days') === 1) {
        return 'دیروز ' + formatedDate
      }
      return formatedDate
    }
  }
}
</script>

<style scoped>
.tag-content {
  border-radius: 12px 4px 4px 12px;
  overflow: hidden;
}
.tag {
  font-size: 10px;
  font-weight: 420;
  padding: 4px 8px;
  gap: 4px;
}
</style>