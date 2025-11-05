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

// registrasi elemen & plugin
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
    chartData: { type: Array, required: true }
})

/* ---------- data untuk grafik ---------- */
const processedChartData = computed(() => ({
    labels: props.chartData.map(i => i.kelas),
    datasets: [
        {
            label: 'Rata‑rata Nilai Kelas',
            data: props.chartData.map(i => i.average_score),
            backgroundColor: 'rgba(99, 102, 241, 0.6)', // indigo transparan
            borderColor: '#6366F1',                      // indigo solid
            borderWidth: 1,
            borderRadius: 3
        }
    ]
}))

/* ---------- opsi grafik ---------- */
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
        y: {
            beginAtZero: true,
            max: 100,
            ticks: { stepSize: 20 },
            title: { display: true, text: 'Rata‑rata nilai' }
        },
        x: { title: { display: true, text: 'Kelas' } }
    },
    plugins: {
        legend: { display: false },
        tooltip: { enabled: false },
        datalabels: {
            color: '#000',
            anchor: 'center',
            align: 'center',
            formatter: v => v.toFixed(2),
            font: { weight: 'bold' }
        }
    }
}

/* ---------- hitung lebar minimum kanvas ---------- */
const canvasMinWidth = computed(() => {
    const labelCount = processedChartData.value.labels.length || 1
    return labelCount * 80   // 80 px per label (ubah sesuai selera)
})
</script>

<template>
    <!-- pembungkus scroll horizontal -->
    <div class="w-full overflow-x-auto md:overflow-x-visible">
        <!-- kanvas: min-width berdasar label, width 100% agar melebar di layar besar -->
        <div class="h-[300px]" :style="{ minWidth: canvasMinWidth + 'px', width: '100%' }">
            <Bar :data="processedChartData" :options="chartOptions" :plugins="[ChartDataLabels]" />
        </div>
    </div>
</template>
