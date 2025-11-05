<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Icon } from "@iconify/vue";
import { toast } from 'vue3-toastify';
import Filter from '../../../../Components/Filter.vue';

const props = defineProps({
    mapelSiswaGuru: Object,
    kelasOptions: Array,
    mapelOptions: Array,
    filters: Object,
    tahun_ajaran_aktif: Object, // Bukan "semester" ya
});


const loadingGuruId = ref(null);

const updateGuru = (id, id_guru) => {
    loadingGuruId.value = id;
    router.put(route('admin.mengajar.setGuruPengajar', id), { id_guru }, {
        preserveScroll: true,
        onSuccess: () => toast.success('Berhasil memperbarui guru'),
        onFinish: () => {
            loadingGuruId.value = null;
        }
    });
};

const setMatpelWajibkelas10 = () => {
    if (props.tahun_ajaran_aktif?.semester !== 'Ganjil') {
        toast.info('Set mapel wajib hanya dilakukan di semester Ganjil');
        return;
    }

    router.get(route('admin.mengajar.mapelwajib'), {
        preserveScroll: true,
    });
};

const duplikat = () => {
    if (props.tahun_ajaran_aktif?.semester !== 'Genap') {
        toast.info('Duplikasi hanya bisa dilakukan di semester Genap');
        return;
    }

    router.get(route('admin.mengajar.duplikat'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Kurikulum' },
            { name: 'Mengajar' }
        ]" />
        <h2 class="heading2">Atur Pengajar</h2>
        <!-- Filter -->
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Filter :options1="mapelOptions" :options2="kelasOptions" :filters="filters" :nama1="'Mata Pelajaran'"
                :nama2="'Kelas'" routes="admin.mengajar.index" :withStatusToggle="true" :withSearch="true"/>
            <button @click="props.tahun_ajaran_aktif?.semester === 'Genap' ? duplikat() : setMatpelWajibkelas10()"
                class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                <Icon icon="typcn:plus" class="size-6 mr-1.5" />
                <span>
                    {{ props.tahun_ajaran_aktif?.semester === 'Genap' ? 'Duplikat Mapel dari Semester Ganjil' : 'Set Mapel Wajib Kelas 10' }}
                </span>
            </button>
        </div>
        <!-- Tabel -->
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter">
                <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Nama</th>
                        <th class="thead-text">Kelas</th>
                        <th class="thead-text">Mata Pelajaran</th>
                        <th class="thead-text">Pengajar</th>
                        <th class="thead-text">aksi </th>
                    </tr>
                </thead>
                <tbody v-if="mapelSiswaGuru.data.length">
                    <tr class="bg-white border-b border-tborder" v-for="(data, index) in mapelSiswaGuru.data"
                        :key="data.id_mapel_siswa_guru">
                        <td class="tbody-text w-13">{{ mapelSiswaGuru.from + index }}</td>
                        <td class="tbody-text">{{ data.siswa.nama_siswa }}</td>
                        <td class="tbody-text min-w-20">{{ data.kelas.nama_kelas }}</td>
                        <td class="tbody-text">{{ data.mapel.nama_pelajaran }}</td>
                        <td class="tbody-text min-w-24">
                            <select :name="index" :id="index" :value="data.guru?.id_guru || ''"
                                @change="updateGuru(data.id_mapel_siswa_guru, $event.target.value)"
                                class="input select-sm" :disabled="loadingGuruId === data.id_mapel_siswa_guru">
                                <option value="">-- Pilih Guru --</option>
                                <option v-for="guru in data.mapel.gurus" :key="guru.id_guru" :value="guru.id_guru">
                                    {{ guru.kode_nama }}
                                </option>
                            </select>
                            <Icon v-if="loadingGuruId === data.id_mapel_siswa_guru" icon="mdi:loading"
                                class="inline ml-1 animate-spin" />
                        </td>
                        <td class="tbody-text w-32">
                            <Link :href="route('admin.mengajar.edit', data.id_mapel_siswa_guru)"
                                class="button2 inline-flex bg-amber-500 mx-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="data.id_mapel_siswa_guru" :id="data.id_mapel_siswa_guru"
                                :routes="'admin.mengajar.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="6" class="text-center font-semibold text-tcontent p-4">Tidak ada matapelajaran</td>
                    </tr>
                </tbody>
            </table>
            <Pagination v-if="mapelSiswaGuru && mapelSiswaGuru.data" :paginator="mapelSiswaGuru" />
        </div>
    </div>
</template>
