<script setup>
import { ref } from 'vue';
import Search from '@/Components/Search.vue';
import Pagination from '@/Components/Pagination.vue';
import DetailButton from '@/Components/DetailButton.vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from "@iconify/vue";

const props = defineProps({
    presensiSiswa: Object,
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
            { name: 'Presensi', link: '/admin/presensi' },
        ]" />

        <h2 class="heading2">
            Presensi Kelas {{ props.kelas.nama_kelas }} / {{ props.mapel.kode_nama }}
        </h2>

        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari Nama Siswa...'" :routes="'admin.presensi.detail'"
                :routeParams="[kelas.id_kelas, mapel.id_mapel]" />
            <Link :href="route('admin.presensi.create', [kelas.id_kelas, mapel.id_mapel])"
                class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Presensi </span>
            </Link>
        </div>

        <div class="relative overflow-x-auto my-2 sm:my-4">
            <table class="w-full text-sm border border-tborder font-inter">
                <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Nama Siswa</th>
                        <th class="thead-text w-24">Izin</th>
                        <th class="thead-text w-24">Sakit</th>
                        <th class="thead-text w-24">Alfa</th>
                        <th class="thead-text w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="presensiSiswa.data.length">
                    <tr v-for="(siswa, index) in presensiSiswa.data" :key="siswa.nis"
                        class="bg-white border-b border-tborder">
                        <td class="tbody-text">{{ presensiSiswa.from + index }}</td>
                        <td class="tbody-text">{{ siswa.nama_siswa }}</td>
                        <td class="tbody-text text-center">{{ siswa.izin }}</td>
                        <td class="tbody-text text-center">{{ siswa.sakit }}</td>
                        <td class="tbody-text text-center">{{ siswa.alfa }}</td>
                        <td class="p-2 text-center">
                            <DetailButton>
                                <template #title>
                                    Detail Presensi - {{ siswa.nama_siswa }}
                                </template>
                                <div class="relative overflow-x-auto max-h-80 overflow-y-auto my-4">
                                    <table class="w-full text-sm font-inter border-collapse border-spacing-0">
                                        <thead class="sticky top-0 z-20 bg-bgtheader">
                                            <tr>
                                                <th colspan="5"
                                                    class="absolute top-0 left-0 w-full h-[1px] bg-tborder z-0"></th>
                                            </tr>
                                            <tr class="text-center relative">
                                                <th class="thead-text max-w-2">No</th>
                                                <th class="thead-text">Tanggal</th>
                                                <th class="thead-text">Status</th>
                                                <th class="thead-text">Keterangan</th>
                                                <th class="thead-text">Aksi</th>
                                                <th colspan="5"
                                                    class="absolute bottom-0 left-0 w-full h-[0.5px] bg-tborder z-0">
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-tcontent">
                                            <tr v-for="(presen, i) in siswa.presensi" :key="presen.id_presensi"
                                                class="hover:bg-gray-50">
                                                <td class="tbody-text">{{ i + 1 }}</td>
                                                <td class="tbody-text">{{ presen.tanggal }}</td>
                                                <td class="tbody-text capitalize">{{ presen.status }}</td>
                                                <td class="tbody-text">{{ presen.keterangan || '-' }}</td>
                                                <td class="tbody-text w-24 md:w-32">
                                                    <Link :href="route('admin.presensi.edit', presen.id_presensi)"
                                                        class="button2 inline-flex bg-amber-500 mr-1">
                                                    <Icon icon="mdi:pencil" class="size-6" />
                                                    </Link>
                                                    <DeleteButton :id="presen.id_presensi"
                                                        :routes="'admin.presensi.destroy'" />
                                                </td>
                                            </tr>
                                            <tr v-if="siswa.presensi.length === 0">
                                                <td colspan="4" class="tbody-text text-center text-gray-500">
                                                    Tidak ada data presensi
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </DetailButton>
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="7" class="text-center text-tcontent font-medium py-4">
                            Tidak ada data presensi
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="presensiSiswa" />
    </div>
</template>
