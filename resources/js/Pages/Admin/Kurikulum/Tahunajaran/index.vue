<script setup>
import { Icon } from "@iconify/vue";
import Pagination from "@/Components/Pagination.vue";

const props = defineProps({
    tahunajarans: Object,
    searchterm: String
})

</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Data Master' },
            { name: 'Tahun Ajaran' }
        ]" />
        <h2 class="heading2">Tabel Tahun Ajaran</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Link :href="route('admin.tahunajaran.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span>Add Tahun Ajaran</span>
            </Link>
        </div>
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Tahun Ajaran</th>
                        <th class="thead-text">Semester</th>
                        <th class="thead-text">Status</th>
                        <th class="thead-text">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="tahunajarans.data.length" class="text-tcontent">
                    <tr v-for="(tahunajaran, index) in tahunajarans.data" :key="index">
                        <td class="tbody-text w-13">{{ index + 1 }}</td>
                        <td class="tbody-text min-w-24">{{ tahunajaran.nama_tahun_ajaran }}</td>
                        <td class="tbody-text">{{ tahunajaran.semester }}</td>
                        <td class="tbody-text">
                            {{ tahunajaran.status ? 'aktif' : 'tidak aktif' }}
                        </td>
                        <td class="tbody-text w-28">
                            <Link :href="route('admin.tahunajaran.edit', tahunajaran.id_tahun_ajaran)"
                                class="button2 inline-flex bg-amber-500 mr-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="tahunajaran.id_tahun_ajaran" :id="tahunajaran.id_tahun_ajaran"
                                :routes="'admin.tahunajaran.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="5" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">
                            Tidak ada tahun ajaran
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="tahunajarans" />
    </div>
</template>