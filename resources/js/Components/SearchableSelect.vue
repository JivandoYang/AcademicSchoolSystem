<script setup>
import { ref, computed, watch, onMounted } from "vue";

const model = defineModel({ type: null, required: true });

const props = defineProps({
    name: { type: String, required: true },
    options: { type: Array, required: true }, // <--- Ubah dari `items` ke `options`
    labelKey: { type: String, default: "label" },
    valueKey: { type: String, default: "value" },
    placeholder: { type: String, default: "Pilih data..." }
});

const search = ref("");
const dropdownOpen = ref(false);
const safeName = computed(() => props.name.toLowerCase().replace(/\s+/g, '_'));

const filteredOptions = computed(() =>
    props.options.filter((item) =>
        item[props.labelKey].toLowerCase().includes(search.value.toLowerCase())
    )
);

function selectItem(item) {
    search.value = item[props.labelKey];
    model.value = item[props.valueKey];
    dropdownOpen.value = false;
}

function hideDropdown() {
    setTimeout(() => (dropdownOpen.value = false), 100);
}

onMounted(() => {
    const selected = props.options.find(i => i[props.valueKey] === model.value);
    if (selected) search.value = selected[props.labelKey];
});

watch(
    () => model.value,
    (newVal) => {
        const selected = props.options.find(i => i[props.valueKey] === newVal);
        if (selected) search.value = selected[props.labelKey];
    },
    { immediate: true }
);
</script>

<template>
    <div class="flex flex-col md:flex-row md:items-center max-w-3xl relative">
        <label :for="safeName" class="basis-1/3 text-lg text-primary font-semibold">
            {{ name }} <span class="font-bold text-red-600">*</span>
        </label>

        <div class="relative basis-2/3">
            <input :id="safeName" v-model="search" :placeholder="placeholder" @focus="dropdownOpen = true"
                @blur="hideDropdown" autocomplete="off" class="border px-3 py-2 w-full rounded" />
            <ul v-if="dropdownOpen && filteredOptions.length"
                class="absolute z-10 bg-white border rounded mt-1 w-full max-h-48 overflow-y-auto">
                <li v-for="item in filteredOptions" :key="item[valueKey]" @mousedown.prevent="selectItem(item)"
                    class="px-3 py-2 hover:bg-gray-100 cursor-pointer">
                    {{ item[labelKey] }}
                </li>
            </ul>
        </div>
    </div>
</template>
