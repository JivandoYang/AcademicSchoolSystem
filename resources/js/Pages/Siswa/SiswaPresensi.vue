<script setup>
import FilterSelect from '@/Components/FilterSelect.vue'
import Pagination from '@/Components/Pagination.vue'
import DetailButton from '@/Components/DetailButton.vue'

const props = defineProps({
    presensi: Object,  // paginated data
    kelasOptions: Array,   // label = "10 IPA‑1 (Ganjil)" dst.
    selectedKelas: [String, Number],  // id_kelas terpilih
})
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full">
        <Breadcrumbs :trail="[
            { name: 'Presensi' }
        ]" />
        <h2 class="heading2 my-4">Presensi</h2>
        <!-- Filter Section -->
        <div class="flex sm:justify-end mb-4">
            <FilterSelect :options1="kelasOptions" :filters="{ id_kelas: selectedKelas }" nama1="Kelas"
                routes="siswa.presensi" />
        </div>

        <!-- Tabel Presensi -->
        <div class="relative overflow-x-auto mb-5">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text">No</th>
                        <th class="thead-text">Mata Pelajaran</th>
                        <th class="thead-text">Total kehadiran</th>
                        <th class="thead-text">Detail</th>
                    </tr>
                </thead>
                <tbody class="text-tcontent">
                    <tr v-for="(data, index) in presensi.data" :key="data.id_mapel_siswa_guru" class="hover:bg-gray-50">
                        <td class="tbody-text w-14">{{ presensi.from + index }}</td>
                        <td class="tbody-text sm:pl-2 md:pl-5 text-left">
                            <span class="block">{{ data.mapel?.nama_pelajaran || '-' }}</span>
                            <span class="text-uploadformat text-xs font-medium">{{ data.guru?.nama_guru || '-' }}</span>
                        </td>
                        <td class="tbody-text px-3">
                            <div class="flex flex-col items-start gap-1">
                                <span class="text-xs font-medium text-gray-600">
                                    {{ data.persentase_hadir }}%
                                </span>
                                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                    <div class="h-full transition-all duration-500 rounded-full" :class="{
                                        'bg-green-500': data.persentase_hadir >= 75,
                                        'bg-yellow-400': data.persentase_hadir >= 50 && data.persentase_hadir < 75,
                                        'bg-red-500': data.persentase_hadir < 50
                                    }" :style="{ width: data.persentase_hadir + '%' }"></div>
                                </div>
                            </div>
                        </td>
                        <td class="tbody-text w-20">
                            <DetailButton :key="index">
                                <template #title>
                                    Detail Presensi
                                </template>
                                <div class="font-semibold text-primary flex flex-col text-lg items-start">
                                    <span>Matapelajaran: {{ data.mapel?.nama_pelajaran || '-' }}</span>
                                    <span>Guru: {{ data.guru?.nama_guru || '-' }}</span>
                                </div>
                                <div class="relative overflow-x-auto max-h-44 overflow-y-auto mt-4">
                                    <table class="w-full text-sm font-inter border-collapse border-spacing-0">
                                        <thead class="sticky top-0 z-20 bg-bgtheader">
                                            <tr>
                                                <th colspan="4"
                                                    class="absolute top-0 left-0 w-full h-[1px] bg-tborder z-0"></th>
                                            </tr>
                                            <tr class="text-center relative">
                                                <th class="thead-text max-w-2">No</th>
                                                <th class="thead-text">Tanggal</th>
                                                <th class="thead-text">Status</th>
                                                <th class="thead-text">Keterangan</th>
                                                <th colspan="4"
                                                    class="absolute bottom-0 left-0 w-full h-[0.5px] bg-tborder z-0">
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-tcontent">
                                            <tr v-for="(presen, index) in data.presensi" :key="presen.id_presensi"
                                                class="hover:bg-gray-50">
                                                <td class="tbody-text">{{ index + 1 }}</td>
                                                <td class="tbody-text">{{ presen.tanggal }}</td>
                                                <td class="tbody-text">{{ presen.status }}</td>
                                                <td class="tbody-text">{{ presen.keterangan || '-' }}</td>
                                            </tr>
                                            <tr v-if="!data.presensi || data.presensi.length === 0">
                                                <td colspan="4" class="tbody-text text-gray-500 text-center">
                                                    Tidak ada data presensi.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </DetailButton>
                        </td>
                    </tr>
                    <tr v-if="presensi.data.length === 0">
                        <td colspan="4" class="text-center p-4 text-tcontent font-semibold">
                            Tidak ada data presensi.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <Pagination :paginator="presensi" />
    </div>
</template>
