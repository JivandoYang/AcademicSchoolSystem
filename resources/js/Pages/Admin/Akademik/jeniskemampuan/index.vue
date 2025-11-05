<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";


const props = defineProps({
    jeniskemampuans: Object,
    searchterm: String
})
const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Tryout', link: '/admin/tryout' },
            { name: 'Jenis Kemampuan' },
        ]" />
        <h2 class="heading2">Tabel Jenis Kemampuan</h2>
        <div class="flex flex-wrap gap-2 m:justify-end">
            <Search v-model="search" :placeholder="'Cari kemampuan...'" :routes="'admin.jeniskemampuan.index'" />
            <Link :href="route('admin.jeniskemampuan.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Jenis Kemampuan </span>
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
                            Nama Kemampuan
                        </th>
                        <th class="thead-text">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody v-if="jeniskemampuans.data.length" class="text-tcontent">
                    <tr v-for="(jeniskemampuan, index) in jeniskemampuans.data" :key="index">
                        <td class="tbody-text w-13">{{ jeniskemampuans.from + index }}</td>
                        <td class="tbody-text">{{ jeniskemampuan.nama_kemampuan }}</td>
                        <td class="tbody-text min-w-24">
                            <Link :href="route('admin.jeniskemampuan.edit', jeniskemampuan.id_kemampuan)"
                                class="button2 inline-flex bg-amber-500 mr-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="jeniskemampuan.id_kemampuan" :id="jeniskemampuan.id_kemampuan" :routes="'admin.jeniskemampuan.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="3" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak ada jenis kemampuan</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="jeniskemampuans" />
    </div>
</template>