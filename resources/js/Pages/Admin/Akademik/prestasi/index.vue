<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    prestasis: Object,
    searchterm: String
})
const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Prestasi' }
        ]" />
        <h2 class="heading2">Tabel Prestasi</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari Prestasi...'" :routes="'admin.prestasi.index'" />
            <Link :href="route('admin.prestasi.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Prestasi </span>
            </Link>
        </div>
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">
                            No
                        </th>
                        <th class="thead-text">
                            Jenis
                        </th>
                        <th class="thead-text">
                            Tingkat
                        </th>
                        <th class="thead-text">
                            Keterangan
                        </th>
                        <th class="thead-text">
                            Pemilik
                        </th>
                        <th class="thead-text">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody v-if="prestasis.data.length" class="text-tcontent">
                    <tr v-for="(prestasi, index) in prestasis.data" :key="index">
                        <td class="tbody-text w-13">{{ prestasis.from + index }}</td>
                        <td class="tbody-text">{{ prestasi.jenis }}</td>
                        <td class="tbody-text">{{ prestasi.tingkat }}</td>
                        <td class="tbody-text">{{ prestasi.keterangan }}</td>
                        <td class="tbody-text">{{ prestasi.siswa?.nama_siswa ?? 'Tidak ditemukan' }}</td>
                        <td class="tbody-text min-w-24">
                            <Link :href="route('admin.prestasi.edit', prestasi.id_prestasi)" class="button2 inline-flex bg-amber-500 mr-1">
                                <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="prestasi.id_prestasi" :id="prestasi.id_prestasi" :routes="'admin.prestasi.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="6" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak ada prestasi</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="prestasis" />
    </div>
</template>