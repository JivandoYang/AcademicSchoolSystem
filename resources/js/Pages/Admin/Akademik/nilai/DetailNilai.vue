<script setup>
import Search from '@/Components/Search.vue';
import { ref } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from "@iconify/vue";

const props = defineProps({
    nilaiSiswa: Object,
    kelas: Object,
    mapel: Object,
    searchterm: String,
});

const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Nilai', link: '/admin/nilai' },
        ]" />
        <h2 class="heading2">Nilai Kelas {{ props.kelas.nama_kelas }} / {{ props.mapel.kode_nama }}</h2>

        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari Nama Siswa...'" :routes="'admin.nilai.detail'" :routeParams="[kelas.id_kelas, mapel.id_mapel]" />
                <Link :href="route('admin.nilai.edit', [kelas.id_kelas, mapel.id_mapel])"
                    class="flex-center button bg-btnblue hover:bg-btnbluedark">
                <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                <span>Set Nilai</span>
            </Link>
        </div>

        <div class="relative overflow-x-auto my-2 sm:my-4">
            <table class="w-full text-sm border border-tborder font-inter">
                <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text min-w-32">Nama Siswa</th>
                        <th class="thead-text">Tugas</th>
                        <th class="thead-text">Harian</th>
                        <th class="thead-text">UTS</th>
                        <th class="thead-text">UAS</th>
                        <th class="thead-text">Nilai Akhir</th>
                        <th class="thead-text min-w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="nilaiSiswa.data.length">
                    <tr v-for="(nilai, index) in nilaiSiswa.data" :key="nilai.id_nilai"
                        class="bg-white border-b border-tborder">
                        <td class="tbody-text">{{ nilaiSiswa.from + index }}</td>
                        <td class="tbody-text">{{ nilai.mapel_siswa_guru.siswa.nama_siswa }}</td>
                        <td class="tbody-text">{{ nilai.nilai_tugas }}</td>
                        <td class="tbody-text">{{ nilai.nilai_harian }}</td>
                        <td class="tbody-text">{{ nilai.nilai_uts }}</td>
                        <td class="tbody-text">{{ nilai.nilai_uas }}</td>
                        <td class="tbody-text">{{ nilai.nilai_akhir ?? '-' }}</td>
                        <td class="p-2 text-center">
                            <DeleteButton :id="nilai.id_nilai" :routes="'admin.nilai.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="8" class="text-center text-tcontent font-medium py-4">Tidak ada data nilai</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :paginator="nilaiSiswa" />
    </div>
</template>
