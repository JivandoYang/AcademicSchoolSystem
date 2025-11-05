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
import ChartDataLabels from 'chartjs-plugin-datalabels'

ChartJS.register(
    RadialLinearScale,
    PointElement,
    LineElement,
    Filler,
    Tooltip,
    Legend,
    ChartDataLabels  // ✅ Plugin tambahan
)

const props = defineProps({
    nilai: { type: Array, default: () => [] }
})

const labels = computed(() => props.nilai.map(i => i.kode_nama))
const dataValues = computed(() => props.nilai.map(i => i.nilai_akhir))

const chartData = computed(() => ({
    labels: labels.value,
    datasets: [{
        label: 'Nilai Akhir',
        data: dataValues.value,
        backgroundColor: 'rgba(137,121,255,0.3)',
        borderColor: '#8979FF',
        borderWidth: 3,
        pointRadius: 4,
        pointHoverRadius: 6,
        pointBackgroundColor: '#8979FF',
        fill: true
    }]
}))

const options = {
    responsive: true,
    maintainAspectRatio: true,
    aspectRatio: 1,
    plugins: {
        legend: { display: false },
        tooltip: {
            enabled: true,
            displayColors: false,
            bodyFont: {
                weight: 'bold',
                size: 12
            },
            callbacks: {
                title: () => '', // ❌ Matikan judul (kode_nama)
                label: (context) => {
                    const index = context.dataIndex;
                    const data = props.nilai[index];
                    const nama = data?.nama_pelajaran || '-';
                    const nilai = context.formattedValue;
                    return `${nama}: ${nilai}`;
                }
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
        }
    },
    scales: {
        r: {
            min: 0,
            max: 100,
            ticks: {
                stepSize: 25,
                beginAtZero: true,
                color: '#bbbbbb', // ✅ Mencerahkan angka step
                font: (ctx) => {
                    const w = ctx.chart.width
                    return {
                        size: w < 400 ? 8 : 10
                    }
                }
            },
            pointLabels: {
                font: (ctx) => {
                    const w = ctx.chart.width;
                    return {
                        size: w < 400 ? 10 : 14
                    };
                },
                color: '#bbbbbb'
            }
        }
    }

}
</script>

<template>
    <div class="w-full max-w-md max-h-[450px] mx-auto aspect-square">
        <Radar :data="chartData" :options="options" />
    </div>
</template>
