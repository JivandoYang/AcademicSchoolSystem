<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    siswas: Object,
    searchterm: String,
    filterStatus: String,
});

const search = ref(props.searchterm);
const filterStatus = ref(props.filterStatus ?? 'new'); // default ke 'new'
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Data Master' },
            { name: 'Siswa' },
        ]" />
        <h2 class="heading2">Tabel Siswa</h2>
        <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
            <Search v-model="search" :placeholder="'Cari siswa atau kelas..'" :routes="'admin.siswa.index'"
                :filterStatus="filterStatus" :withStatusToggle="true" />

            <Link :href="route('admin.siswa.create')"
                class="flex-center button bg-btnblue hover:bg-btnbluedark self-start">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add Siswa </span>
            </Link>
        </div>

        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter">
                <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Nama</th>
                        <th class="thead-text">NIS</th>
                        <th class="thead-text">NISN</th>
                        <th class="thead-text">Kelas</th>
                        <th class="thead-text">Kelamin</th>
                        <th class="thead-text">Agama</th>
                        <th class="thead-text">No Telp</th>
                        <th class="thead-text">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="siswas.data.length" class="text-tcontent">
                    <tr v-for="(siswa, index) in siswas.data" :key="index" class="bg-white border-b border-tborder">
                        <td class="tbody-text w-13">{{ siswas.from + index }}</td>
                        <td class="tbody-text min-w-24">{{ siswa.nama_siswa }}</td>
                        <td class="tbody-text">{{ siswa.nis }}</td>
                        <td class="tbody-text min-w-24">{{ siswa.nisn }}</td>
                        <td class="tbody-text min-w-20">{{ siswa.kelas.nama_kelas }}</td>
                        <td class="tbody-text ">{{ siswa.jenis_kelamin }}</td>
                        <td class="tbody-text ">{{ siswa.agama }}</td>
                        <td class="tbody-text min-w-24">{{ siswa.no_telp }}</td>
                        <td class="tbody-text min-w-40">
                            <DetailButton>
                                <template #title>Detail Siswa - {{ siswa.nama_siswa }}</template>
                                <div class="space-y-2">
                                    <h2 class="font-semibold text-lg text-primary">Data Orang Tua</h2>
                                    <div class="flex space-x-3">
                                        <div><strong>Ayah:</strong> {{ siswa.orangtua?.nama_ayah || '-' }}</div>
                                        <div><strong>Ibu:</strong> {{ siswa.orangtua?.nama_ibu || '-' }}</div>
                                    </div>
                                </div>

                                <!-- Prestasi -->
                                <div class="space-y-2 py-2 border-y border-tborder">
                                    <h2 class="font-semibold text-lg text-primary">Prestasi Siswa</h2>
                                    <div v-if="siswa.prestasi.length" class="mb-2">
                                        <table class="w-full border text-left text-sm border-tborder">
                                            <thead class="bg-gray-100 text-gray-700 uppercase">
                                                <tr>
                                                    <th class="thead-text text-center px-2 py-1.5">Jenis Prestasi</th>
                                                    <th class="thead-text text-center px-2 py-1.5">Tingkat</th>
                                                    <th class="thead-text text-center px-2 py-1.5">Keterangan</th>
                                                    <th class="thead-text text-center px-2 py-1.5">Tanggal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="p in siswa.prestasi" :key="p.id" class="hover:bg-gray-50">
                                                    <td class="tbody-text px-2 py-1.5">{{ p.jenis }}</td>
                                                    <td class="tbody-text px-2 py-1.5">{{ p.tingkat }}</td>
                                                    <td class="tbody-text px-2 py-1.5">{{ p.keterangan }}</td>
                                                    <td class="tbody-text px-2 py-1.5">{{ new
                                                        Date(p.created_at).toLocaleDateString('id-ID') }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div v-else class="text-gray-500">Belum ada prestasi.</div>
                                </div>

                                <!-- Foto Siswa -->
                                <div class="space-y-2">
                                    <h2 class="font-semibold text-lg text-primary">Foto Siswa</h2>
                                    <img v-if="siswa.path_gambar" :src="`/storage/${siswa.path_gambar}`"
                                        alt="Foto siswa" class="rounded-lg border w-1/2 max-w-xs object-cover" />
                                    <p v-else class="text-sm text-primary italic">
                                        Belum diinput foto
                                    </p>
                                </div>
                            </DetailButton>
                            <Link :href="route('admin.siswa.edit', siswa.nis)"
                                class="button2 inline-flex bg-amber-500 mx-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="siswa.nis" :id="siswa.nis" :routes="'admin.siswa.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="8" class="text-center font-semibold text-tcontent p-4">Tidak ada siswa</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="siswas" />
    </div>
</template>