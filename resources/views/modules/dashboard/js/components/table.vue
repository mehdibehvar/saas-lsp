<template>
  <div class="table-responsive">
    <table class="text-center hover-focus header-sm">
      <thead>
      <tr>
        <th v-for="(th, index) in data.head" :key="index">
          {{ th }}
        </th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="tr in data.body">
        <td v-for="(td, index) in tr" :key="index">
          <template v-if="td instanceof Object">
            <span v-if="td.type === 'tooltip'" :data-tooltip="td.text">{{ td.value }}</span>
            <i v-if="td.type === 'icon'" class="icon cursor-pointer" :class="td.icon" @click="loadModal(td.id)"></i>
          </template>
          <span class="fa-number" v-else>
            {{ td }}
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>

  <Modal :show-modal="showModal" :data="modalData" @close="toggleModal" :key="url"></Modal>
</template>

<script>
import Modal from "./modal.vue";

export default {
  name: 'Table',
  components: {
    Modal
  },
  props: {
    data: Object,
    url: String
  },
  data: function () {
    return {
      modalData: [],
      showModal: false
    }
  },
  mounted() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()))
    });
  },
  methods: {
    async loadModal(id) {
      this.modalData = await this.getData(this.url + '/detail'+'?id='+id)
      this.toggleModal(true)
    },
    async getData(url) {
      const response = await axios.get(url)
      if (response.status === 200) {
        return response.data.data.data;
      }
    },
    toggleModal(show) {
      this.showModal = show;
    },
  }
}
</script>

<style scoped>

</style>