<script setup>
import { ref, watch, onMounted } from 'vue'
import { Icon } from '@iconify/vue'
import 'flag-icons/css/flag-icons.min.css'

// Output ke parent
const model = defineModel({ type: String, required: false })

const props = defineProps({
    name: String,
    placeholder: String,
    showLabel: { type: Boolean, default: true },
    nullable: { type: Boolean, default: false },
})

// Data negara
const formatNegara = [
    { label: 'Indonesia +62', value: '+62', flagCode: 'id' },
    { label: 'Malaysia +60', value: '+60', flagCode: 'my' },
    { label: 'Singapore +65', value: '+65', flagCode: 'sg' },
    { label: 'Brunei Darussalam +673', value: '+673', flagCode: 'bn' },
    { label: 'Thailand +66', value: '+66', flagCode: 'th' },
    { label: 'Vietnam +84', value: '+84', flagCode: 'vn' },
    { label: 'Philippines +63', value: '+63', flagCode: 'ph' },
    { label: 'Laos +856', value: '+856', flagCode: 'la' },
    { label: 'Cambodia +855', value: '+855', flagCode: 'kh' },
    { label: 'Myanmar +95', value: '+95', flagCode: 'mm' },
    { label: 'Timor Leste +670', value: '+670', flagCode: 'tl' },
    { label: 'United States +1', value: '+1', flagCode: 'us' },
    { label: 'United Kingdom +44', value: '+44', flagCode: 'gb' },
    { label: 'Japan +81', value: '+81', flagCode: 'jp' },
    { label: 'South Korea +82', value: '+82', flagCode: 'kr' },
    { label: 'China +86', value: '+86', flagCode: 'cn' },
    { label: 'India +91', value: '+91', flagCode: 'in' },
    { label: 'Saudi Arabia +966', value: '+966', flagCode: 'sa' },
]

// State
const selectedCode = ref('+62')
const dropdownOpen = ref(false)
const phoneNumber = ref('')

// Saat mounted, pecah model awal (untuk edit)
onMounted(() => {
    if (model.value) {
        const match = formatNegara.find(item => model.value.startsWith(item.value))
        if (match) {
            selectedCode.value = match.value
            phoneNumber.value = model.value.slice(match.value.length)
        } else {
            selectedCode.value = '+62'
            phoneNumber.value = model.value
        }
    }
})

// Gabungkan setiap kali selectedCode / phoneNumber berubah
watch([selectedCode, phoneNumber], () => {
    const clean = phoneNumber.value.replace(/\s+/g, '')
    model.value = clean ? selectedCode.value + clean : null
})

// Ganti kode negara
function selectCode(code) {
    selectedCode.value = code
    dropdownOpen.value = false
}

// Ambil flag dari selectedCode
function getFlagCodeFromSelected() {
    const found = formatNegara.find(item => item.value === selectedCode.value)
    return found?.flagCode || ''
}
</script>

<template>
    <div class="flex flex-col md:flex-row md:items-start gap-2 md:gap-0 max-w-3xl relative z-30">
        <!-- Label -->
        <label v-if="showLabel" class="w-full md:basis-1/3 md:text-lg text-primary font-semibold">
            {{ name }}
            <span v-if="!nullable" class="font-bold text-red-600">*</span>
        </label>

        <!-- Input Section -->
        <div :class="showLabel ? 'w-full md:basis-2/3' : 'w-full'">
            <div class="flex relative w-full">
                <!-- Custom Dropdown -->
                <div class="border border-r-0 rounded-l-sm px-2 py-1.5 bg-gray-100 cursor-pointer min-w-[110px] flex justify-between items-center gap-2"
                    @click="dropdownOpen = !dropdownOpen">
                    <span class="flex items-center gap-2">
                        <span class="fi" :class="'fi-' + getFlagCodeFromSelected().toLowerCase()"></span>
                        {{ selectedCode }}
                    </span>
                    <Icon icon="mdi:chevron-down" class="text-lg" />
                </div>

                <!-- Dropdown List -->
                <div v-show="dropdownOpen"
                    class="absolute left-0 top-full mt-1 z-10 bg-white border rounded w-full max-h-48 overflow-y-auto shadow">
                    <ul>
                        <li v-for="option in formatNegara" :key="option.value" @click="selectCode(option.value)"
                            class="px-3 py-2 hover:bg-gray-100 cursor-pointer flex items-center gap-2">
                            <span class="fi" :class="'fi-' + option.flagCode.toLowerCase()"></span>
                            {{ option.label }}
                        </li>
                    </ul>
                </div>

                <!-- Input Nomor -->
                <input v-model="phoneNumber" type="tel" :placeholder="placeholder" :required="!nullable"
                    class="w-full border rounded-r-sm py-1.5 px-3" />
            </div>
        </div>
    </div>
</template>
