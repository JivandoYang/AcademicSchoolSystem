<script setup>
import { computed } from 'vue'
import { Radar } from 'vue-chartjs'
import {
    Chart as ChartJS,
    RadialLinearScale,
    PointElement,
    LineElement,
    Filler,
    Tooltip,
    Legend
} from 'chart.js'
import ChartDataLabels from 'chartjs-plugin-datalabels' // ✅ Tambah plugin

ChartJS.register(
    RadialLinearScale,
    PointElement,
    LineElement,
    Filler,
    Tooltip,
    Legend,
    ChartDataLabels // ✅ Registrasi plugin
)

/* ---------- props ---------- */
const props = defineProps({
    tryout: { type: Array, default: () => [] }
})

/* ---------- data ---------- */
const labels = computed(() => props.tryout.map(i => i.nama_kemampuan))
const dataValues = computed(() => props.tryout.map(i => i.nilai_kemampuan))

const chartData = computed(() => ({
    labels: labels.value,
    datasets: [{
        label: 'Nilai Tryout',
        data: dataValues.value,
        backgroundColor: 'rgba(255,99,132,0.25)',
        borderColor: '#FF6384',
        borderWidth: 3,
        pointRadius: 4,
        pointHoverRadius: 6,
        pointBackgroundColor: '#FF6384',
        fill: true
    }]
}))

/* ---------- opsi ---------- */
const options = {
    responsive: true,
    maintainAspectRatio: false,
    aspectRatio: 1,
    plugins: {
        legend: { display: false },
        tooltip: {
            enabled: true,
            displayColors: false,
            bodyFont: {
                weight: 'bold',
                size: 12
            }
        },
        datalabels: {
            display: true,
            color: '#000',
            font: ctx => {
                const w = ctx.chart.width;
                return {
                    weight: 'bold',
                    size: w < 400 ? 10 : 12
                };
            },
            formatter: value => `${value}`,
            align: 'start',
            anchor: 'start',
            offset: 5
        },
        tooltip: {
            enabled: true,
            displayColors: false,
            bodyFont: {
                weight: 'bold',
                size: 12
            },
            callbacks: {
                title: () => '',
                label: (ctx) => {
                    const index = ctx.dataIndex
                    const label = props.tryout[index]?.nama_kemampuan ?? '-'
                    const nilai = ctx.formattedValue
                    return `${label} : ${nilai}`
                }
            }
        },

    },
    scales: {
        r: {
            min: 0,
            max: 1000,
            ticks: {
                stepSize: 250,
                beginAtZero: true,
                color: '#bbbbbb', // ✅ angka step lebih terang
                font: (ctx) => {
                    const w = ctx.chart.width;
                    return {
                        size: w < 400 ? 8 : 10
                    };
                }
            },
            pointLabels: {
                font: (ctx) => {
                    const w = ctx.chart.width;
                    return {
                        size: w < 400 ? 10 : 14
                    };
                },
                color: '#bbbbbb' // ✅ label R lebih terang
            }
        }
    }
}
</script>

<template>
    <div class="w-full max-h-[450px] mx-auto aspect-square py-3 pl-2">
        <!-- tak perlu plugin list; datalabel sudah dimatikan di options -->
        <Radar :data="chartData" :options="options" />
    </div>
</template>
