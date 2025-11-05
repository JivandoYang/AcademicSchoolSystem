<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    orangtuas: Object,
    searchterm: String
})
const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full">
        <Breadcrumbs :trail="[
            { name: 'Data Master' },
            { name: 'Orangtua'},
        ]" />
        <h2 class="heading2">Tabel Orangtua</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari Orangtua...'" :routes="'admin.orangtua.index'" />
            <Link :href="route('admin.orangtua.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Orangtua </span>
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
                            Ayah
                        </th>
                        <th class="thead-text">
                            Ibu
                        </th>
                        <th class="thead-text">Anak Siswa</th>
                        <th class="thead-text">
                            no_telp
                        </th>
                        <th class="thead-text">
                            Alamat
                        </th>
                        <th class="thead-text">
                            aksi
                        </th>
                    </tr>
                </thead>
                <tbody v-if="orangtuas.data.length" class="text-tcontent">
                    <tr v-for="(orangtua, index) in orangtuas.data" :key="index">
                        <td class="tbody-text w-13">{{ orangtuas.from + index }}</td>
                        <td class="tbody-text min-w-24">{{ orangtua.nama_ayah }}</td>
                        <td class="tbody-text min-w-24">{{ orangtua.nama_ibu }}</td>
                        <td class="tbody-text min-w-44">
                            {{ orangtua.siswa && orangtua.siswa.length ? orangtua.siswa.map(s => s.nama_siswa).join(', ') : '-' }}
                        </td>
                        <td class="tbody-text">{{ orangtua.no_telp }}</td>
                        <td class="tbody-text min-w-44">{{ orangtua.alamat }}</td>
                        <td class="tbody-text min-w-24">
                            <Link :href="route('admin.orangtua.edit', orangtua.id_ortu)"
                                class="button2 inline-flex bg-amber-500 mr-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="orangtua.id_ortu" :id="orangtua.id_ortu" :routes="'admin.orangtua.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="6" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak ada orangtua</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="orangtuas" />
    </div>
</template>