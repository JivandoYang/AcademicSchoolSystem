<script setup>
import Pagination from "@/Components/Pagination.vue";

const props = defineProps({
    prestasis: Object, // data prestasi siswa
});
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Prestasi' }
        ]" />
        <h2 class="heading2 mt-4 mb-8">Prestasi</h2>
        <div class="relative overflow-x-auto mb-5">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text">No</th>
                        <th class="thead-text">Jenis</th>
                        <th class="thead-text">Tingkat</th>
                        <th class="thead-text">Keterangan</th>
                    </tr>
                </thead>
                <tbody v-if="prestasis.data.length" class="text-tcontent">
                    <tr v-for="(item, index) in prestasis.data" :key="index">
                        <td class="tbody-text py-3">{{ prestasis.from + index }}</td>
                        <td class="tbody-text min-w-24">{{ item.jenis }}</td>
                        <td class="tbody-text min-w-24">{{ item.tingkat }}</td>
                        <td class="tbody-text min-w-44">{{ item.keterangan }}</td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="4" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak
                            ada data prestasi</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :paginator="prestasis" />
    </div>
</template>
