<script setup>
import { onMounted } from 'vue';



const props = defineProps({
  proformaList: Array,
});
onMounted(() => {
//   console.log(props.proformaList);
});

</script>
<template>
 <div>
         <table v-if="proformaList.length > 0" class="text-center bordered striped  item-padding">
                <thead>
                    <tr>
                        <th>پیش فاکتورهای قبلی</th>
                        <th></th>                        
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in proformaList" :key="index">
                        <td> {{ item.title }}</td>
                        <td>{{ item.date }}</td>
                        <td>{{item.price  }} </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="text-center">
                <p class="text-warning">هیچ پیش فاکتوری ایجاد نشده است</p>
            </div>
        </div>
</template>         
                                                                                                                                                                                                                                                                                                                                                                   