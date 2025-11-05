<script setup>
import { computed } from 'vue'
import { Icon } from "@iconify/vue";

const model = defineModel({ type: null, required: true })
const props = defineProps({
    options: {
        type: Array,
        required: true,
    },
    name: {
        type: String,
        required: true,
    },
    labelKey: {
        type: String,
        required: true,
    },
    valueKey: {
        type: String,
        required: true,
    },
})

const safeName = computed(() => props.name.toLowerCase().replace(/\s+/g, '_'))

</script>

<template>
    <div class="relative">
        <select :id="safeName" :name="safeName" v-model="model" required
            class="appearance-none bg-btnblue hover:bg-btnbluedark button pr-10 focus:bg-btnbluedark focus:outline-none">
            <option value="" disabled selected>Pilih {{ name }}</option>
            <option v-for="option in options" :key="option[valueKey]" :value="option[valueKey]">
                {{ option[labelKey] }}
            </option>
        </select>
        <Icon icon="mdi:chevron-down"
            class="absolute size-4 right-3 top-1/2 -translate-y-1/2 pointer-events-none text-white z-10" />
    </div>
</template>
