<script setup>
import { computed } from 'vue'
import { Bar } from 'vue-chartjs'
import ChartDataLabels from 'chartjs-plugin-datalabels'
import {
    Chart as ChartJS,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend
} from 'chart.js'

ChartJS.register(ChartDataLabels, BarElement, CategoryScale, LinearScale, Tooltip, Legend)

const props = defineProps({
    peluangSNBP: Object,
    latestTryout: Object
})

// Ambil nilai rapor & peluang SNBP
const nilaiRapor = computed(() => props.peluangSNBP?.nilai_rapor_siswa ?? 0)
const top40 = computed(() => props.peluangSNBP?.rata_rata_top_40 ?? 100)
const peluangSNBP = computed(() => props.peluangSNBP?.peluang_snbp ?? 0)

// Ambil nilai tryout dan hitung peluang UTBK
const nilaiTryout = computed(() => props.latestTryout?.nilai_tryout ?? 0)
const peluangUTBK = computed(() => Math.round((nilaiTryout.value / 600) * 100))

// Warna batang
const warnaBatang = v => (v >= 100 ? '#8BFF79' : '#FF797B')

// Dataset chart
const chartData = computed(() => ({
    labels: ['SNBP', 'UTBK'],
    datasets: [{
        label: 'Peluang (%)',
        data: [peluangSNBP.value, peluangUTBK.value],
        backgroundColor: [
            warnaBatang(peluangSNBP.value),
            warnaBatang(peluangUTBK.value)
        ],
        borderRadius: 4
    }]
}))

// Opsi chart
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
        y: {
            min: 0,
            max: 100,
            ticks: {
                stepSize: 25,
                callback: v => `${v}%`
            }
        }
    },
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: {
                label: ctx => {
                    const index = ctx.dataIndex
                    if (index === 0) {
                        return `${nilaiRapor.value} / ${top40.value}`
                    } else if (index === 1) {
                        return `${nilaiTryout.value} / 600`
                    }
                    return ''
                }
            },
            displayColors: false,
            bodyFont: {
                weight: 'bold'
            }
        },
        datalabels: {
            color: '#000',
            anchor: 'center',
            align: 'start',
            formatter: v => `${Math.min(v ?? 0, 100)}%`,
            font: { weight: 'bold' }
        }
    }
}
</script>

<template>
    <div class="w-full max-h-[450px] mx-auto aspect-square py-3">
        <div class="w-full h-[97%]">
            <Bar :data="chartData" :options="chartOptions" />
        </div>

        <!-- legend custom -->
        <div class="flex gap-6 justify-center text-sm">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-sm block bg-[#8BFF79]"></span>
                <span>Diterima</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-sm block bg-[#FF797B]"></span>
                <span>Tidak diterima</span>
            </div>
        </div>
    </div>
</template>
