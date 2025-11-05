<script setup>
import { Icon } from "@iconify/vue";
import Filter from '@/Components/Filter.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    groups: Object,
    mapelOptions: Array,
    kelasOptions: Array,
    filters: Object,
});
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Presensi' }
        ]" />
        <h2 class="heading2">Tabel Presensi</h2>

        <!-- Filter -->
        <div class="flex-center flex-wrap gap-3 sm:justify-between">
            <h4 class="font-semibold text-xs pt-2">Klik detail untuk melihat presensi per siswa</h4>
            <div class="flex flex-wrap gap-2 md:justify-end">
                <Filter :options1="mapelOptions" :options2="kelasOptions" :filters="filters" :nama1="'Mata Pelajaran'"
                    :nama2="'Kelas'" :routes="'admin.presensi.index'" :withSearch="false" :withStatusToggle="true" />
            </div>
        </div>

        <!-- Tabel -->
        <div class="relative overflow-x-auto my-2 sm:my-4">
            <table class="w-full text-sm border border-tborder font-inter">
                <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Kelas</th>
                        <th class="thead-text">Mata Pelajaran</th>
                        <th class="thead-text">Tahun Ajaran</th>
                        <th class="thead-text min-w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="groups.data.length" class="text-tcontent">
                    <tr v-for="(item, index) in groups.data" :key="index" class="bg-white border-b border-tborder">
                        <td class="tbody-text">{{ groups.from + index }}</td>
                        <td class="tbody-text">{{ item.kelas.nama_kelas }}</td>
                        <td class="tbody-text">{{ item.mapel.nama_pelajaran }}</td>
                        <td class="tbody-text">
                            {{
                                item.kelas.tahunajaran.nama_tahun_ajaran
                                    .split('/')
                                    .map(t => t.trim().slice(-2))
                                    .join('/') + ' - ' + (item.kelas.tahunajaran.semester)
                            }}
                        </td>
                        <td class="p-2 font-medium text-center space-x-1">
                            <Link
                                :href="route('admin.presensi.detail', { id_kelas: item.id_kelas, id_mapel: item.id_mapel })"
                                class="button2 inline-flex bg-green-500 hover:bg-green-600">
                            <Icon icon="material-symbols:info-outline" class="size-6" />
                            </Link>
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="4" class="text-center font-semibold text-tcontent p-4">
                            Tidak ada data presensi
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <Pagination :paginator="groups" />
    </div>
</template>
