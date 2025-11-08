<script setup>
    import { ref, watch, computed, onMounted, onBeforeUnmount } from 'vue'
    import {
        Chart as ChartJS,
        LineElement,
        PointElement,
        LineController,
        LinearScale,
        CategoryScale,
        Tooltip,
        Legend,
        Filler,
        Title,
    } from 'chart.js'

    ChartJS.register(
        LineElement,
        PointElement,
        LineController,
        LinearScale,
        CategoryScale,
        Tooltip,
        Legend,
        Filler,
        Title,
    )

    const props = defineProps({
        data: { type: Object, required: true },
        options: { type: Object, default: () => ({}) },
    })

    const canvasRef = ref(null)
    let chartInstance = null

    const baseOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { display: true, beginAtZero: true },
            x: { display: true },
        },
        plugins: {
            legend: { display: false },
            title: { display: false },
        },
    }

    const mergedOptions = computed(() => ({
        ...baseOptions,
        ...(props.options || {}),
    }))

    onMounted(() => {
        const ctx = canvasRef.value.getContext('2d')
        chartInstance = new ChartJS(ctx, {
            type: 'line',
            data: props.data,
            options: mergedOptions.value,
        })
    })

    onBeforeUnmount(() => {
        if (chartInstance) {
            chartInstance.destroy()
            chartInstance = null
        }
    })

    watch(
        () => props.data,
        (newData) => {
            if (chartInstance && newData) {
                chartInstance.data = newData
                chartInstance.update()
            }
        },
        { deep: true },
    )

    watch(
        mergedOptions,
        (newOpts) => {
            if (chartInstance && newOpts) {
                chartInstance.options = newOpts
                chartInstance.update()
            }
        },
        { deep: true },
    )
</script>

<template>
  <div style="position: relative; height: 280px; width: 100%;">
    <canvas ref="canvasRef"></canvas>
  </div>
</template>