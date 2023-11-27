<template>
  <div class="row m-3">
    <div class="col-xl-4 col-sm-6" v-for="(course, index) in data.courses">
      <div class="card-enrollment" :style="'--theme:'+course.color">
        <div class="thumbnail mb-2 mb-sm-2 mb-md-0" :class="{'theme': course.banner_url}">
          <img :src="course.banner_url" :alt="course.title">
          <div class="header">
            <div class="text">
              <span class="title">{{ course.title }}</span>
              <small class="subtitle" v-show="course.teacher_name">{{ course.teacher_name }}</small>
            </div>
          </div>
        </div>
        <div class="progress-section">
          <small class="subtitle">{{ course.progress_percent }}٪</small>
          <div class="progress sm">
            <div :style="'width:'+course.progress_percent+'%'"></div>
          </div>
        </div>
        <div class="footer">
          <a :href="course.chapter_url"
             class="btn transparent-white">
            <i class="si-menu-r"></i>
            سرفصل‌ها
          </a>
          <div class="separator"></div>
          <a :href="course.continue_url" class="btn transparent-white">
            <i class="si-play-circle"></i>
            ادامه دوره
          </a>
        </div>
      </div>
    </div>

    <div class="col-xxl-4 col-sm-6" v-if="data.courses && data.courses.length">
      <a :href="data.more_course_url"
         class="card-add-section secondary flex-xxl-column justify-content-center">
        <i class="si-playlist-play"></i>
        <span class="title fa-number">مشاهده همه</span>
      </a>
    </div>
  </div>

</template>

<script>
export default {
  name: 'Course',
  props: {
    data: Object,
  },
}
</script>

<style scoped>
.card-enrollment .header {
  position: inherit !important;
}
</style>