<script setup>
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import InputSelect from '@/Components/InputSelect.vue'
import SearchableSelect from "@/Components/SearchableSelect.vue"
import InputText from '@/Components/InputText.vue'
import { toast } from 'vue3-toastify'

// Props
const props = defineProps({
    tahunAjaranOptions: Array,
    kelasOptions: Array,
    siswaOptions: Array, // ✅ Langsung dari controller
    selected: Object
})

// State
const selectedTahunAjaran = ref(props.selected.id_tahun_ajaran || '')
const selectedKelas = ref(props.selected.id_kelas || '')
const selectedSiswa = ref('')
const komentar = ref('')

// Watcher: Fetch ulang data saat filter berubah
watch([selectedTahunAjaran, selectedKelas], ([newTahun, newKelas]) => {
    router.get(route('admin.laporan'), {
        id_tahun_ajaran: newTahun,
        id_kelas: newKelas
    }, {
        preserveState: true,
        replace: true
    })
})

// Download PDF
const cetakRapor = async () => {
    if (!selectedTahunAjaran.value || !selectedKelas.value || !selectedSiswa.value) {
        toast.error('Harap pilih Tahun Ajaran, Kelas, dan Siswa terlebih dahulu!')
        return
    }

    const url = route('admin.cetak', {
        id_tahun_ajaran: selectedTahunAjaran.value,
        id_kelas: selectedKelas.value,
        nis: selectedSiswa.value,
        komentar: komentar.value
    })

    try {
        const response = await fetch(url, {
            credentials: 'include',
            headers: { 'Accept': 'application/pdf' }
        })

        if (!response.ok) {
            const error = await response.json()
            toast.error(`Gagal cetak rapor: ${error.message}`)
        } else {
            const blob = await response.blob()
            const fileURL = window.URL.createObjectURL(blob)
            window.open(fileURL, '_blank')
        }
    } catch (error) {
        toast.error(`Terjadi kesalahan saat mencetak rapor: ${error.message}`)
    }
}

// ✅ Ambil siswa langsung dari props
const siswaOptions = computed(() => props.siswaOptions || [])
</script>


<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full max-w-3xl">
        <Breadcrumbs :trail="[
            { name: 'Rapor' }
        ]" />
        <h2 class="text-primary font-bold my-3 text-xl">Cetak Rapor</h2>
        <hr class="mb-5 border-1">
        <div class="space-y-5 text-tcontent">
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-0 max-w-3xl">
                <label for="id_tahun_ajaran" class="basis-1/3 text-lg text-primary font-semibold">
                    Tahun Ajaran <span class="font-bold text-red-600">*</span>
                </label>
                <div class="relative basis-2/3">
                    <select id="id_tahun_ajaran" name="id_tahun_ajaran" v-model="selectedTahunAjaran" required
                        class="appearance-none bg-white border rounded-sm w-full py-1.5 px-3 pr-10">
                        <option value="" disabled>Pilih Tahun Ajaran</option>
                        <option v-for="option in tahunAjaranOptions" :key="option.id_tahun_ajaran"
                            :value="option.id_tahun_ajaran">
                            {{ option.nama_tahun_ajaran }} - {{ option.semester === 'Ganjil' ? 'Ganjil' : 'Genap' }}
                        </option>
                    </select>
                    <Icon icon="mdi:chevron-down"
                        class="absolute right-3 size-4 top-1/2 -translate-y-1/2 pointer-events-none z-10" />
                </div>
            </div>
            <InputSelect v-model="selectedKelas" :options="kelasOptions" name="Kelas" labelKey="nama_kelas"
                valueKey="id_kelas" />
            <SearchableSelect v-model="selectedSiswa" name="Siswa" :options="siswaOptions" label-key="nama_siswa"
                value-key="nis" placeholder="Pilih siswa..." />
            <InputText v-model="komentar" name="Komentar" type="text"
                placeholder="Masukkan komentar rapor (opsional)" />
            <div class="flex justify-end pt-2">
                <button @click="cetakRapor"
                    class="cursor-pointer flex items-center gap-2 button bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    <Icon icon="mdi:file-outline" class="size-5" />
                    <span>Download Rapor</span>
                </button>
            </div>
        </div>
    </div>
</template>
