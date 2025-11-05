<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    mapels: Object,
    searchterm: String
})

const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Matapelajaran' }
        ]" />
        <h2 class="heading2">Tabel Matapelajaran</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari matapelajaran...'" :routes="'admin.matapelajaran.index'" />
            <Link :href="route('admin.matapelajaran.create')"
                class="flex-center button bg-btnblue hover:bg-btnbluedark self-start">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Matapelajaran </span>
            </Link>
        </div>
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter">
                <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">
                            No
                        </th>
                        <th class="thead-text">
                            Nama Matapelajaran
                        </th>
                        <th class="thead-text">
                            Kode Nama
                        </th>
                        <th class="thead-text">
                            Pengajar
                        </th>
                        <th class="thead-text">
                            Tingkat
                        </th>
                        <th class="thead-text">
                            wajib
                        </th>
                        <th class="thead-text">
                            aksi
                        </th>
                    </tr>
                </thead>
                <tbody v-if="mapels.data.length" class="text-tcontent">
                    <tr v-for="(mapel, index) in mapels.data" :key="index" class="bg-white border-b border-tborder">
                        <td class="tbody-text w-13">{{ mapels.from + index }}</td>
                        <td class="tbody-text">{{ mapel.nama_pelajaran }}</td>
                        <td class="tbody-text">{{ mapel.kode_nama }}</td>
                        <td class="tbody-text"><span
                                v-if="mapel.gurus && mapel.gurus.length">
                                <span v-for="(guru, index) in mapel.gurus" :key="guru.id_guru">
                                    {{ guru.kode_nama }}<span v-if="index < mapel.gurus.length - 1">, </span>
                                </span>
                            </span>
                            <span v-else>Tidak ada</span>
                        </td>
                        <td class="tbody-text">{{ mapel.tingkat }}</td>
                        <td class="tbody-text ">
                            <Icon :icon="mapel.status ? 'icon-park-solid:correct' : 'mdi:cancel-bold'" class="mx-auto"
                                :class="mapel.status ? 'size-6 text-green-500' : 'size-7 text-red-500'" />
                        </td>
                        <td class="tbody-text min-w-24">
                            <Link :href="route('admin.matapelajaran.edit', mapel.id_mapel)"
                                class="button2 inline-flex bg-amber-500 mr-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="mapel.id_mapel" :id="mapel.id_mapel" :routes="'admin.matapelajaran.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="6" class="text-center font-semibold text-tcontent p-4">Tidak ada matapelajaran</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination v-if="mapels && mapels.data" :paginator="mapels" />
    </div>
</template>