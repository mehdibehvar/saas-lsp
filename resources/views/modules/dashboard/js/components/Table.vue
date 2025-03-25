<template>
  <div class="table-responsive pb-3">
    <table class="text-center hover-focus header-sm">
      <thead>
        <tr>
          <th
            v-for="(th, index) in data.head"
            :key="index"
            :class="{ 'text-end': index === 0 }"
          >
            {{ th }}
          </th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="tr in data.body">
          <td v-for="(td, index) in tr" :key="index" :class="{ 'text-end': index === 0 }">
            <template v-if="td instanceof Object">
              <div v-if="td.type === 'avatar'">
                <img class="avatar lg" :src="td.url ?? ''"
                     :data-tooltip="td.tooltip" :alt="td.tooltip">
                <span>{{ td.title }}</span>
              </div>
              <span v-if="td.type === 'tooltip'" :data-tooltip="td.tooltip">{{ td.text }}</span>
              <span
                v-if="td.type === 'ajax'"
                @click="loadModal(td.url)"
                class="cursor-pointer"
              >
                <i v-if="td.icon" :class="td.icon" class="icon"></i>
                <span v-if="td.text">{{ td.text }}</span>
              </span>
              <a
                v-if="td.type === 'redirect'"
                :href="td.url"
                target="_blank"
                class="btn-light-primary sm"
              >
                <i v-if="td.icon" :class="td.icon"></i>
                <span v-if="td.text">{{ td.text }}</span>
              </a>
            </template>
            <span
              class="fa-number d-block"
              :class="{ 'text-end': index === 0 }"
              v-else
            >
              {{ td }}
            </span>
          </td>
        </tr>
      </tbody>
    </table>
    <pagination :perv-page="data.perv_page" :next-page="data.next_page" @update-data="updateData"/>
  </div>

  <Modal :show-modal="showModal" :data="modalData" @close="toggleModal"></Modal>
</template>

<script>
import Modal from './Modal.vue';
import Pagination from './partials/Pagination.vue';

export default {
  name: 'Table',
  components: {
    Modal,
    Pagination,
  },
  emits: ['update-data'],
  props: {
    data: Object,
    index: Number,
  },
  data: function () {
    return {
      modalData: [],
      showModal: false,
    };
  },
  mounted() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()));
    });
  },
  methods: {
    async loadModal(url) {
      this.modalData = await this.getData(url);
      this.toggleModal(true);
    },
    async getData(url) {
      const response = await axios.get(url);
      if (response.status === 200) {
        return response.data.data.data;
      }
    },
    toggleModal(show) {
      this.showModal = show;
    },
    async updateData(url) {
      if (!url) {
        return;
      }
      this.$emit('update-data', url, this.index);
    },
  },
};
</script>

<style scoped></style>
