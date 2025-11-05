<script setup>
import { ref, computed } from 'vue'
import InputSelect from '@/Components/InputSelect.vue'
import { toast } from 'vue3-toastify'
import SearchableSelect from "@/Components/SearchableSelect.vue";
import InputText from "@/Components/InputText.vue";

const props = defineProps({
    tahunAjaran: Object,  // Contoh: { id_tahun_ajaran, nama_tahun_ajaran, semester, kelas: [...] }
})

// State
const selectedKelas = ref('')
const selectedSiswa = ref('')
const komentar = ref('')

// Ambil kelas dari tahunAjaran
const kelasOptions = computed(() => {
    return props.tahunAjaran?.kelas || []
})

// Ambil siswa dari kelas yang dipilih
const siswaOptions = computed(() => {
    const kelas = kelasOptions.value.find(k => k.id_kelas == selectedKelas.value)
    return kelas?.siswa || []
})

// Fungsi cetak Rapor (sama kayak admin)
const cetakRapor = async () => {
    if (!props.tahunAjaran?.id_tahun_ajaran || !selectedKelas.value || !selectedSiswa.value) {
        toast.error('Harap pilih Kelas dan Siswa terlebih dahulu!')
        return
    }

    const url = route('guru.cetak', {
        id_kelas: selectedKelas.value,
        nis: selectedSiswa.value,
        komentar: komentar.value
    })

    try {
        const response = await fetch(url, {
            credentials: 'include',  // supaya cookie session dikirim
            headers: {
                'Accept': 'application/pdf',
            }
        })
        if (!response.ok) {
            const error = await response.json()
            toast.error(`Gagal cetak rapor: ${error.message}`)
        } else {
            // Kalau sukses response pdf
            const blob = await response.blob()
            const fileURL = window.URL.createObjectURL(blob)
            window.open(fileURL, '_blank')
        }
    } catch (error) {
        toast.error(error)
    }
}
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full max-w-3xl">
        <Breadcrumbs :trail="[
            { name: 'Rapor' }
        ]" />
        <h2 class="text-primary font-bold my-3 text-xl">Cetak Rapor Guru</h2>
        <hr class="mb-5 border-1" />
        <div class="space-y-5 text-tcontent">
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-0 max-w-3xl">
                <label class="basis-1/3 text-lg text-primary font-semibold">Tahun Ajaran</label>
                <div class="basis-2/3 font-semibold">
                    {{ props.tahunAjaran.nama_tahun_ajaran }} -
                    {{ props.tahunAjaran.semester === 1 ? 'Ganjil' : 'Genap' }}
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
