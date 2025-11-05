<script setup>
import Filter from '@/Components/Filter.vue';

const props = defineProps({
    siswaList: Object,
    mapelOptions: Array,
    kelasOptions: Array,
    filters: Object,
});

</script>
<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Siswa Aktif' }
        ]" />
        <h2 class="heading2">Siswa Aktif Pada Matapelajaran</h2>
        <!-- Filter Mata Pelajaran & Kelas -->
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Filter :options1="mapelOptions" :options2="kelasOptions" :filters="filters" :nama1="'Mata Pelajaran'"
                :nama2="'Kelas'" :routes="'guru.index'" :withSearch="true" :searchPlaceholder="'Cari Nama Siswa...'" />
        </div>
        <!-- Tabel siswaList -->
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">NIS</th>
                        <th class="thead-text">Nama Siswa</th>
                        <th class="thead-text">Kelas</th>
                        <th class="thead-text">Matapelajaran</th>
                    </tr>
                </thead>
                <tbody v-if="siswaList.data.length" class="text-tcontent">
                    <tr v-for="(item, index) in siswaList.data" :key="index">
                        <td class="tbody-text">{{ siswaList.from + index }}</td>
                        <td class="tbody-text">{{ item.siswa.nis }}</td>
                        <td class="tbody-text">{{ item.siswa.nama_siswa }}</td>
                        <td class="tbody-text">{{ item.kelas.nama_kelas }}</td>
                        <td class="tbody-text">
                            {{ item.mapel.join(',') }}
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="8" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak ada siswa</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="siswaList" />
    </div>
</template>