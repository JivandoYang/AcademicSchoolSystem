<script setup>
import { Bar } from 'vue-chartjs'
import { computed } from 'vue'
import ChartDataLabels from 'chartjs-plugin-datalabels'
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend
} from 'chart.js'

ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
    ChartDataLabels
)

const props = defineProps({
    nilaiAll: {
        type: Array,
        default: () => []
    }
})

// Urutkan berdasarkan tahun ajaran dan semester (Ganjil dulu)
const sortedNilaiAll = computed(() => {
    return [...props.nilaiAll].sort((a, b) => {
        if (a.tahun_ajaran === b.tahun_ajaran) {
            return a.semester === 'Ganjil' ? -1 : 1
        }
        return a.tahun_ajaran.localeCompare(b.tahun_ajaran)
    })
})

const labels = computed(() => sortedNilaiAll.value.map(i => i.tahun_ajaran))
const dataValues = computed(() => sortedNilaiAll.value.map(i => i.nilai_akhir))

// Gradien warna untuk batang
const gradientColors = computed(() => {
    const startColor = [100, 149, 237]; // cornflower blue
    const endColor = [138, 43, 226];    // blueviolet
    const count = dataValues.value.length

    return Array.from({ length: count }, (_, i) => {
        const ratio = i / (count - 1 || 1)
        const r = Math.round(startColor[0] + (endColor[0] - startColor[0]) * ratio)
        const g = Math.round(startColor[1] + (endColor[1] - startColor[1]) * ratio)
        const b = Math.round(startColor[2] + (endColor[2] - startColor[2]) * ratio)
        return `rgba(${r}, ${g}, ${b}, 0.8)`
    })
})

const chartData = computed(() => ({
    labels: labels.value,
    datasets: [
        {
            label: 'Nilai Akhir Sepanjang Tahun',
            data: dataValues.value,
            backgroundColor: gradientColors.value,
            borderRadius: 8,
        }
    ]
}))

const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            enabled: true,
            callbacks: {
                label: ctx => `${ctx.parsed.y ?? 0}`
            },
        },
        datalabels: {
            color: '#000',
            anchor: 'center',
            align: 'center',
            font: { weight: 'bold' },
            formatter: val => `${val}`,
        }
    },
    scales: {
        y: {
            min: 0,
            max: 100,
            ticks: {
                stepSize: 25,
                beginAtZero: true
            }
        },
        x: {
            ticks: {
                autoSkip: false,
                maxRotation: 0,
                minRotation: 0,
            }
        }
    }
}

const canvasMinWidth = computed(() => {
    const labelCount = labels.value.length || 1
    return labelCount * 140
})

</script>

<template>
    <!-- wrapper: scrollable on small screens -->
    <div class="w-full overflow-x-auto md:overflow-x-visible mt-3">
        <!-- canvas wrapper: fixed height, dynamic minWidth, full width on md+ -->
        <div class="h-[300px]" :style="{ minWidth: canvasMinWidth + 'px', width: '100%' }">
            <Bar :data="chartData" :options="options" :plugins="[ChartDataLabels]" />
        </div>
    </div>
</template>
