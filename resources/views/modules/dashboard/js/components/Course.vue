<template>
  <div class="padding">
    <div class="row align-items-stretch">
      <div class="col-xxl-4 col-sm-6" v-for="(course, index) in data.courses">
        <div class="card-enrollment" :style="'--theme:'+ course.color">
          <div class="header">
            <div class="icon">
              <img v-if="course.image" :src="course.image" :alt="course.title">
              <i v-else class="si-play-circle"></i>
            </div>
            <div class="text">
              <span class="title">{{ course.title }}</span>
              <small class="subtitle">{{ course.teacher_name }}</small>
            </div>
          </div>
          <div class="progress-section">
            <small class="subtitle">٪{{ course.progress_percent }}</small>
            <div class="progress sm">
              <div :style="'width:' + course.progress_percent+'%'"></div>
            </div>
          </div>
          <div class="footer">
            <a :href="course.chapter_url" class="btn transparent-white">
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
      <div class="col-xxl-4 col-sm-6" v-if="data.courses.length">
        <a :href="data.more_course_url"
           class="card-add-section secondary flex-xxl-column justify-content-center">
          <i class="si-playlist-play"></i>
          <span class="title fa-number">مشاهده همه</span>
        </a>
      </div>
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

</style>