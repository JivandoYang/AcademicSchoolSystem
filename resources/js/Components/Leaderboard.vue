<script setup>
import { computed } from 'vue'
import { Bar } from 'vue-chartjs'
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Tooltip,
    Legend
} from 'chart.js'

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip, Legend)

/* ---------- props ---------- */
const props = defineProps({
    dataLeaderboard: {          // sudah berupa objek data Chart.js
        type: Object,
        required: true
    }
})

/* ---------- opsi grafik ---------- */
const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true, position: 'top', labels: { color: '#000' }
        },
        tooltip: { enabled: true },
        datalabels: {
            color: '#000',
            font: { weight: 'bold' }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            max: 1000,
            ticks: { stepSize: 250 },
            title: { display: true, text: 'Skor' }
        },
        x: { title: { display: true, text: 'Jenis Kemampuan' } }
    }
}

/* ---------- hitung lebar minimum kanvas ----------
   80 px per label sudah cukup; ubah jika mau lebih renggang */
const canvasMinWidth = computed(() => {
    const labelCount = props.dataLeaderboard.labels?.length || 1
    return labelCount * 140
})
</script>

<template>
    <!-- wrapper: scroll di mobile, normal di md↑ -->
    <div class="w-full overflow-x-auto md:overflow-x-visible">
        <!-- kanvas: tinggi fix, min‑width dinamis, width 100% di layar besar -->
        <div class="h-[300px]" :style="{ minWidth: canvasMinWidth + 'px', width: '100%' }">
            <Bar :data="dataLeaderboard" :options="options" />
        </div>
    </div>
</template>
