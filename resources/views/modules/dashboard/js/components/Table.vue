<template>
  <div class="position-relative">
    <div v-if="isLoading" class="loading-overlay">
      <Loading
          :active="true"
          :can-cancel="false"
          :is-full-page="false"
          :backgroundColor="'var(--primary)'"
          :color="'var(--primary)'"
      />
    </div>
    <div class="table-responsive pb-3">
      <table class="text-center hover-focus header-sm">
        <thead>
        <tr>
          <th
              v-for="(th, index) in data.head"
              :key="`head-${index}`"
              :class="{ 'text-end': index === 0 }"
          >
            {{ th }}
          </th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(row, rowIndex) in data.body" :key="`row-${rowIndex}`">
          <td
              v-for="(cell, colIndex) in row"
              :key="`cell-${rowIndex}-${colIndex}`"
              :class="{ 'text-end': colIndex === 0 }"
          >
            <TableCell :cell="cell" @load-modal="loadModal"/>
          </td>
        </tr>
        </tbody>
      </table>
      <Pagination
          v-if="data.perv_page || data.next_page"
          :perv-page="data.perv_page"
          :next-page="data.next_page"
          @update-data="updateData"/>    </div>
    <Modal :show-modal="showModal" :data="modalData" @close="toggleModal"/>
  </div>
</template>

<script>
import {get} from '@assets/js/app/utilities/httpClient/httpClient';

import Modal from './Modal.vue';
import Pagination from './partials/Pagination.vue';
import TableCell from './partials/TableCell.vue';
import Loading from "vue-loading-overlay";

export default {
  name: 'Table',
  components: {Modal, Pagination, TableCell, Loading},
  emits: ['update-data'],
  props: {
    data: {type: Object, required: true},
    index: Number,
  },
  data() {
    return {
      modalData: [],
      showModal: false,
      modalCache: new Map(),
      isLoading: false
    };
  },
  methods: {
    async loadModal(url) {
      if (this.modalCache.has(url)) {
        this.modalData = this.modalCache.get(url);
        this.toggleModal(true);
        return;
      }
      this.isLoading = true;
      try {
        const response = await get(url);
        this.modalData = response.success === true ? response.data.data || [] : [];
        this.modalCache.set(url, this.modalData);
        this.toggleModal(true);
      } catch (error) {
        console.error('Error loading modal data:', error);
      } finally {
        this.isLoading = false;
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

<style scoped>
.loading-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  display: flex;
  justify-content: center;
  padding-top: 200px;
  background: rgba(255, 255, 255, 0.8);
}
</style>
