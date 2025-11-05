<script setup>
import { computed } from 'vue'
import { Bar } from 'vue-chartjs'
import ChartDataLabels from 'chartjs-plugin-datalabels'
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale
} from 'chart.js'

ChartJS.register(
    ChartDataLabels,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale
)

const props = defineProps({
    dataPresensi: Array
})

/* label bulan */
const chartLabels = computed(() => props.dataPresensi[0]?.labels ?? [])

/* dataset */
const datasets = computed(() =>
    props.dataPresensi.map(item => ({
        label: item.kelas,
        data: item.data,
        backgroundColor: 'rgba(14, 165, 233, 0.6)',
        borderColor: '#0EA5E9',
        borderWidth: 1,
        borderRadius: 3
    }))
)

/* data & opsi */
const chartData = computed(() => ({ labels: chartLabels.value, datasets: datasets.value }))

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: { label: c => `${c.parsed.y.toFixed(2)}%` }
        },
        datalabels: {
            color: '#000',
            anchor: 'center',
            align: 'center',
            formatter: v => `${v.toFixed(2)}%`,
            font: { weight: 'bold' }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            max: 100,
            ticks: { stepSize: 20 },
            title: { display: true, text: 'Persentase Kehadiran (%)' }
        },
        x: { title: { display: true, text: 'Bulan' } }
    }
}

const canvasMinWidth = computed(() => {
    const labelCount = chartLabels.value.length || 1
    return labelCount * 100 // min 80px per label
})
</script>

<template>
    <!-- Pembungkus scroll -->
    <div class="w-full overflow-x-auto md:overflow-x-visible">
        <!-- Div dalamnya fleksibel: min-width berdasarkan label, tapi tetap lebar penuh -->
        <div class="h-[300px]" :style="{
            minWidth: canvasMinWidth + 'px',
            width: '100%'  // agar tetap full di layar lebar
        }">
            <Bar :data="chartData" :options="chartOptions" :plugins="[ChartDataLabels]" />
        </div>
    </div>
</template>
