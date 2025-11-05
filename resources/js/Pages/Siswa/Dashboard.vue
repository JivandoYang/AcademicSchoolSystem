<script setup>
import { computed } from 'vue'
import GrafikNilaiSiswa from '@/Components/GrafikNilaiSiswa.vue'
import GrafikTryoutSiswa from '@/Components/GrafikTryoutSiswa.vue'
import Leaderboard from '@/Components/Leaderboard.vue'
import GrafikNilaiAkhir from '../../Components/GrafikNilaiAkhir.vue'
import PeluangMasuk from '../../Components/PeluangMasuk.vue'

const props = defineProps({
    nilai: Array,
    tryout: Array,
    leaderboard: Object,
    nilaiAll: Array,
    peluangSNBP: Object,
    latestTryout: Object,
})


const hasNilai = computed(() => props.nilai && props.nilai.length > 0)
const hasTryout = computed(() => props.tryout && props.tryout.length > 0)
const hasLeaderboard = computed(() => props.leaderboard && props.leaderboard.labels?.length > 0)
const hasNilaiAll = computed(() => props.nilaiAll && props.nilaiAll.length > 0)

const baseColors = ['#8979FF', '#FF928A', '#3CC3DF'] // Top 1, 2, 3

const chartData = computed(() => ({
    labels: props.leaderboard.labels,
    datasets: props.leaderboard.datasets.map((dataset, index) => ({
        ...dataset,
        backgroundColor: baseColors[index % baseColors.length],
        borderRadius: 2,
        barThickness: 35,
    }))
}))

const dummyLeaderboard = {
    labels: ['Numerik', 'Verbal', 'Penalaran Umum', 'Kuantitatif', 'Figural'],
    datasets: [
        {
            label: 'Top 1',
            data: [550, 600, 590, 580, 560],
            backgroundColor: 'rgba(75, 192, 192, 0.7)',
        },
        {
            label: 'Top 2',
            data: [500, 580, 570, 560, 540],
            backgroundColor: 'rgba(153, 102, 255, 0.7)',
        },
        {
            label: 'Top 3',
            data: [450, 560, 540, 530, 520],
            backgroundColor: 'rgba(255, 159, 64, 0.7)',
        },
    ],
}

const dummyNilai = [
    { kode_nama: 'MTK', nilai_akhir: 85 },
    { kode_nama: 'B. Inggris', nilai_akhir: 90 },
    { kode_nama: 'IPA', nilai_akhir: 75 },
    { kode_nama: 'IPS', nilai_akhir: 80 },
    { kode_nama: 'PAI', nilai_akhir: 70 },
    { kode_nama: 'SBK', nilai_akhir: 95 },
]

const dummyTryout = [
    { nama_kemampuan: 'Numerik', nilai_kemampuan: 400 },
    { nama_kemampuan: 'Verbal', nilai_kemampuan: 600 },
    { nama_kemampuan: 'Penalaran Umum', nilai_kemampuan: 600 },
    { nama_kemampuan: 'Kuantitatif', nilai_kemampuan: 550 },
    { nama_kemampuan: 'Figural', nilai_kemampuan: 559 },
]

</script>

<template>
    <div class="grid grid-cols-1 lg:grid-cols-2 px-2 gap-3 font-semibold">
        <div class="col-span-1 lg:col-span-2 px-4 py-2.5 bg-white rounded-md">
            <p>Nilai Akhir Tiap Semester</p>
            <div v-if="hasNilaiAll">
                <!-- Tambahkan komponen chart nilaiAll jika sudah dibuat -->
                <GrafikNilaiAkhir :nilaiAll="nilaiAll" />
            </div>
            <div v-else class="text-sm text-gray-500">Belum ada data nilai akhir sepanjang tahun.</div>
        </div>

        <!-- Nilai Mapel (Radar atau Bar Chart) -->
        <div class="col-span-1 lg:col-span-2 pl-4 py-2.5 bg-white rounded-md">
            <p class="mb-2">Mata pelajaran</p>
            <div v-if="hasNilai">
                <GrafikNilaiSiswa :nilai="nilai" />
            </div>
            <div v-else class="text-sm text-gray-500">Belum ada data nilai mata pelajaran.</div>
        </div>

        <!-- Tryout Radar -->
        <div class="pl-4 py-2.5 bg-white rounded-md">
            <p>Tryout</p>
            <div v-if="hasTryout">
                <GrafikTryoutSiswa :tryout="tryout" />
            </div>
            <div v-else class="text-sm text-gray-500">Belum melakukan tryout.</div>
        </div>

        <!-- PTN Simulation -->
        <div class="px-4 py-2.5 bg-white rounded-md">
            <p>Dapat diterima diperguruan tinggi</p>
            <PeluangMasuk v-if="peluangSNBP?.peluang_snbp != null || latestTryout?.nilai_tryout != null"
                :peluangSNBP="peluangSNBP" :latestTryout="latestTryout" />
            <div v-else class="text-sm text-gray-500">Data peluang belum tersedia.</div>
        </div>

        <!-- Leaderboard -->
        <div class="col-span-1 lg:col-span-2 pl-4 py-2.5 bg-white rounded-md">
            <p>Leaderboard setiap jenis kemampuan</p>
            <div v-if="hasLeaderboard">
                <Leaderboard :dataLeaderboard="chartData" />
            </div>
            <div v-else class="text-sm text-gray-500">Belum melakukan tryout.</div>
        </div>
    </div>
</template>
