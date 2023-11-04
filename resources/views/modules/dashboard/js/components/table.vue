<template>
  <div class="table-responsive">
    <table class="text-center hover-focus header-sm">
      <thead>
      <tr>
        <th v-for="(th, index) in data.head"
            :class="[data.head.length - 1 === index ? 'text-end' : '', index === 0 ? 'text-start' : '']">
          {{ th }}
        </th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="tr in data.body">
        <td v-for="(td, index) in tr"
            :class="[tr.length - 1 === index ? 'text-end' : '', index === 0 ? 'text-start' : '']">
          {{ td }}
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  name: 'table',
  props: {
    data: Object
  },
}
</script>

<style scoped>

</style>