<script setup>
import Pagination from '@/Components/Pagination.vue';
import FilterSelect from '@/Components/FilterSelect.vue';
import { toast } from 'vue3-toastify'

const props = defineProps({
    nilais: Object,
    kelasOptions: Array,
    selectedKelas: [String, Number],
});

const cetakRaporSiswa = async () => {
    try {
        const url = route('siswa.cetak')
        const response = await fetch(url, {
            credentials: 'include',
            headers: {
                'Accept': 'application/pdf'
            }
        })
        if (!response.ok) {
            const error = await response.json()
            toast.error(`Gagal cetak rapor: ${error.message}`)
        } else {
            const blob = await response.blob()
            const fileURL = window.URL.createObjectURL(blob)
            window.open(fileURL, '_blank')
        }
    } catch (err) {
        toast.error('Terjadi kesalahan saat mencetak rapor.')
    }
}

</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full">
        <Breadcrumbs :trail="[{ name: 'Nilai' }]" />
        <h2 class="heading2 my-4">Nilai</h2>

        <!-- Filter Select -->
        <div class="flex sm:justify-between mb-4 space-x-2">
            <button @click="cetakRaporSiswa"
                class="cursor-pointer flex items-center gap-2 button bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                <Icon icon="mdi:file-outline" class="size-5" />
                <span>Download Rapor</span>
            </button>

            <FilterSelect :options1="kelasOptions" :filters="{ id_kelas: selectedKelas }" nama1="Kelas"
                :withSearch="false" routes="siswa.nilai" />
        </div>
        <!-- Table -->
        <div class="relative overflow-x-auto mb-5">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text">No</th>
                        <th class="thead-text min-w-[250px]">Mata Pelajaran</th>
                        <th class="thead-text text-center">Tugas</th>
                        <th class="thead-text text-center">Harian</th>
                        <th class="thead-text text-center">UTS</th>
                        <th class="thead-text text-center">UAS</th>
                        <th class="thead-text text-center">Akhir</th>
                    </tr>
                </thead>
                <tbody v-if="nilais.data.length" class="text-tcontent">
                    <tr v-for="(item, index) in nilais.data" :key="item.id_mapel_siswa_guru"
                        class="border-t border-tborder">
                        <td class="tbody-text px-3 py-2">{{ nilais.from + index }}</td>
                        <td class="tbody-text sm:pl-2 md:pl-5 text-left">
                            <span class="block">{{ item.mapel?.nama_pelajaran || '-' }}</span>
                            <span class="text-uploadformat text-xs font-medium">{{ item.guru?.nama_guru || '-' }}</span>
                        </td>
                        <td class="tbody-text px-3 py-2 text-center">{{ item.nilai?.nilai_tugas ?? '-' }}</td>
                        <td class="tbody-text px-3 py-2 text-center">{{ item.nilai?.nilai_harian ?? '-' }}</td>
                        <td class="tbody-text px-3 py-2 text-center">{{ item.nilai?.nilai_uts ?? '-' }}</td>
                        <td class="tbody-text px-3 py-2 text-center">{{ item.nilai?.nilai_uas ?? '-' }}</td>
                        <td class="tbody-text px-3 py-2 text-center">{{ item.nilai?.nilai_akhir ?? '-' }}</td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="7" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">
                            Tidak ada data nilai.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            <Pagination :paginator="nilais" />
        </div>
    </div>
</template>
