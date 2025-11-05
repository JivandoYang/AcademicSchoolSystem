<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    gurus: Object,
    searchterm: String
})

const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Data Master' },
            { name: 'Guru' }
        ]" />
        <h2 class="heading2">Tabel Guru</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari guru...'" :routes="'admin.guru.index'" />
            <Link :href="route('admin.guru.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Guru </span>
            </Link>
        </div>
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">NIK</th>
                        <th class="thead-text">Nama</th>
                        <th class="thead-text">kode</th>
                        <th class="thead-text">noTelp</th>
                        <th class="thead-text">aksi</th>
                    </tr>
                </thead>
                <tbody v-if="gurus.data.length" class="text-tcontent">
                    <tr v-for="(guru, index) in gurus.data" :key="index">
                        <td class="tbody-text w-13">{{ gurus.from + index }}</td>
                        <td class="tbody-text">{{ guru.nik }}</td>
                        <td class="tbody-text min-w-32">
                            {{ guru.nama_guru }}{{ guru.isKPL ? ' (KPL)' : '' }}
                        </td>
                        <td class="tbody-text min-w-16">{{ guru.kode_nama }}</td>
                        <td class="tbody-text min-w-24">{{ guru.no_telp }}</td>
                        <td class="tbody-text min-w-40">
                            <DetailButton>
                                <template #title>Foto guru - {{ guru.nama_guru }}</template>
                                <img v-if="guru.path_gambar" :src="`/storage/${guru.path_gambar}`" alt="gambar guru" class="w-full pb-2" />
                                <p v-else class="text-sm text-primary italic"> Belum diinput foto </p>
                            </DetailButton>
                            <Link :href="route('admin.guru.edit', guru.id_guru)"
                                class="button2 inline-flex bg-amber-500 mx-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="guru.id_guru" :id="guru.id_guru" :routes="'admin.guru.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="5" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak
                            ada guru</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="gurus" />
    </div>
</template>