<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    kelass: Object,
    searchterm: String,
    filterStatus: String,
});

const search = ref(props.searchterm);
const filterStatus = ref(props.filterStatus ?? 'new');
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Kelas' },
        ]" />
        <h2 class="heading2">Tabel Kelas</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari kelas...'" :routes="'admin.kelas.index'"
                :filterStatus="filterStatus" :withStatusToggle="true" />
            <Link :href="route('admin.kelas.create')"
                class="flex-center button bg-btnblue hover:bg-btnbluedark self-start">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span>Add Kelas</span>
            </Link>
        </div>
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Nama Kelas</th>
                        <th class="thead-text">Wali Guru</th>
                        <th class="thead-text">Jumlah Murid</th>
                        <th class="thead-text">Tahun</th>
                        <th class="thead-text">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="kelass.data.length" class="text-tcontent">
                    <tr v-for="(kelas, index) in kelass.data" :key="index">
                        <td class="tbody-text w-13">{{ kelass.from + index }}</td>
                        <td class="tbody-text min-w-24">{{ kelas.nama_kelas }}</td>
                        <td class="tbody-text">{{ kelas.guru ? kelas.guru.nama_guru : 'Tidak ada' }}</td>
                        <td class="tbody-text">{{ kelas.jumlah_siswa }}</td>
                        <td class="tbody-text">
                            {{
                                kelas.tahunajaran.nama_tahun_ajaran
                                    .split('/')
                                    .map(t => t.trim().slice(-2))
                                    .join('/') + ' - ' + (kelas.tahunajaran.semester)
                            }}
                        </td>
                        <td class="tbody-text min-w-24">
                            <Link :href="route('admin.kelas.edit', kelas.id_kelas)"
                                class="button2 inline-flex bg-amber-500 mr-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="kelas.id_kelas" :id="kelas.id_kelas" :routes="'admin.kelas.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="5" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">
                            Tidak ada kelas
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="kelass" />
    </div>
</template>