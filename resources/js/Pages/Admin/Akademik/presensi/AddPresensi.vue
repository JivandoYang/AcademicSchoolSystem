<script setup>
import { useForm } from '@inertiajs/vue3'
import InputSelect from '@/Components/InputSelect.vue'
import InputText from '@/Components/InputText.vue'
import { ref } from 'vue'
import { toast } from 'vue3-toastify'
import Breadcrumbs from '@/Components/Breadcrumbs.vue'
import Search from '@/Components/Search.vue'

const props = defineProps({
    presensiOptions: Array,
    kelas: Object,
    mapel: Object,
    searchterm: String,
})

const search = ref(props.searchterm);

const statusOptions = [
    { id: 'hadir', name: 'Hadir' },
    { id: 'izin', name: 'Izin' },
    { id: 'sakit', name: 'Sakit' },
    { id: 'alfa', name: 'Alfa' }
]

// default hari ini (format cocok untuk input type=date)
const today = new Date().toISOString().split('T')[0]
const tanggalGlobal = ref(today) // REAKTIF, jadi bisa dipakai v-model

const form = useForm({
    presensi_data: props.presensiOptions.map(item => ({
        id_mapel_siswa_guru: item.id_mapel_siswa_guru,
        status: 'hadir',
        keterangan: '',
    }))
})

const submitForm = () => {
    // inject tanggalGlobal ke semua row sebelum submit
    form.presensi_data = form.presensi_data.map(row => ({
        ...row,
        tanggal: tanggalGlobal.value
    }))

    form.post(route('admin.presensi.store'), {
        onError: (errors) => {
            const firstError = Object.values(errors)[0]
            if (firstError) toast.error(firstError)
        },
    })
}
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Presensi', link: '/admin/presensi' },
            { name: `Add Presensi` }
        ]" />

        <h2 class="heading2">
            Add Presensi Kelas {{ kelas.nama_kelas }} / {{ mapel.kode_nama }}
        </h2>

        <form @submit.prevent="submitForm">
            <div class="text-right my-4">
                <div class="flex flex-wrap gap-2 md:justify-end">
                    <Search v-model="search" :placeholder="'Cari Nama Siswa...'" :routes="'admin.presensi.create'"
                        :routeParams="[kelas.id_kelas, mapel.id_mapel]" />
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="typcn:plus" class="size-6 mr-1.5" />
                        <span> Tambah Presensi </span>
                    </button>
                </div>
            </div>

            <!-- Tabel Presensi -->
            <div class="relative overflow-x-auto max-h-[500px] overflow-y-auto">
                <table class="w-full text-sm font-inter border-collapse border-spacing-0">
                    <thead class="sticky top-0 z-20 bg-bgtheader">
                        <tr>
                            <th class="thead-text">No</th>
                            <th class="thead-text">Nama</th>
                            <th class="thead-text">Tanggal</th>
                            <th class="thead-text">Status</th>
                            <th class="thead-text">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody v-if="presensiOptions.length">
                        <tr v-for="(item, index) in presensiOptions" :key="item.id_mapel_siswa_guru"
                            class="text-center bg-white border-b">
                            <td class="tbody-text">{{ index + 1 }}</td>
                            <td class="tbody-text">{{ item.nama_siswa }}</td>
                            <td class="tbody-text">
                                <!-- semua row pakai tanggalGlobal -->
                                <InputText v-model="tanggalGlobal" type="date" :showLabel="false" name="Tanggal" />
                            </td>
                            <td class="tbody-text">
                                <InputSelect v-model="form.presensi_data[index].status" :options="statusOptions"
                                    :showLabel="false" name="Status" labelKey="name" valueKey="id" />
                            </td>
                            <td class="tbody-text">
                                <InputText v-model.lazy="form.presensi_data[index].keterangan" :nullable="true"
                                    :showLabel="false" name="Keterangan" placeholder="Opsional" />
                            </td>
                        </tr>
                    </tbody>
                    <tbody v-else>
                        <tr>
                            <td colspan="5" class="text-center font-semibold text-tcontent p-4">
                                Tidak ada siswa ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</template>
