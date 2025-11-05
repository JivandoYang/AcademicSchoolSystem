<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";
import DetailButton from '@/Components/DetailButton.vue'

const props = defineProps({
    tryouts: Object,
    searchterm: String
})

const search = ref(props.searchterm);

</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Tryout' }
        ]" />
        <h2 class="heading2">Tabel Tryout</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari tryout...'" :routes="'admin.tryout.index'" />
            <Link :href="route('admin.jeniskemampuan.index')" class="flex-center button bg-amber-500 hover:bg-amber-600">
            <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
            <span> Set Kemampuan </span>
            </Link>
            <Link :href="route('admin.tryout.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Tryout </span>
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
                            Siswa
                        </th>
                        <th class="thead-text">
                            Nilai Tryout
                        </th>
                        <th class="thead-text">
                            Periode
                        </th>
                        <th class="thead-text">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody v-if="tryouts.data.length" class="text-tcontent">
                    <tr v-for="(tryout, index) in tryouts.data" :key="index">
                        <td class="tbody-text w-13">{{ tryouts.from + index }}</td>
                        <td class="tbody-text">{{ tryout.siswa.nama_siswa }}</td>
                        <td class="tbody-text">{{ tryout.nilai_tryout }}</td>
                        <td class="tbody-text">{{ tryout.periode }}</td>
                        <td class="tbody-text min-w-36">
                            <DetailButton>
                                <template #title>Detail Tryout #{{ tryout.id_tryout }}</template>
                                <div class="overflow-x-auto mb-3">
                                    <table class="min-w-full">
                                        <thead class="bg-bgtheader">
                                            <tr class="text-center">
                                                <th class="thead-text">Jenis Kemampuan</th>
                                                <th class="thead-text">Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="kemampuan in tryout.jenis_kemampuan"
                                                :key="kemampuan.id_kemampuan">
                                                <td class="tbody-text">{{ kemampuan.nama_kemampuan }}</td>
                                                <td class="tbody-text">{{ kemampuan.pivot.nilai_kemampuan }}</td>
                                            </tr>
                                            <tr class="bg-gray-50">
                                                <td class="tbody-text font-semibold">Total Nilai</td>
                                                <td class="tbody-text font-semibold">{{ tryout.nilai_tryout }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </DetailButton>
                            <Link :href="route('admin.tryout.edit', tryout.id_tryout)"
                                class="button2 inline-flex bg-amber-500 mx-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="tryout.id_tryout" :id="tryout.id_tryout" :routes="'admin.tryout.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="5" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak
                            ada tryout</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination v-if="tryouts && tryouts.data" :paginator="tryouts" />
    </div>
</template>