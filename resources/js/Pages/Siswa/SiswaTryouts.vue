<script setup>
import Pagination from '@/Components/Pagination.vue';
import DetailButton from '@/Components/DetailButton.vue';

const props = defineProps({
    tryouts: Object, // paginasi tryout dari backend
});

</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Tryouts' }
        ]" />
        <h2 class="heading2 mt-4 mb-8">Tryouts</h2>
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text">No</th>
                        <th class="thead-text">Nilai Tryout</th>
                        <th class="thead-text">Periode</th>
                        <th class="thead-text">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="tryouts.data.length" class="text-tcontent">
                    <tr v-for="(tryout, index) in tryouts.data" :key="tryout.id_tryout" class="border-t border-tborder">
                        <td class="tbody-text">{{ tryouts.from + index }}</td>
                        <td class="tbody-text">{{ tryout.nilai_tryout }}</td>
                        <td class="tbody-text">{{ tryout.periode }}</td>
                        <td class="tbody-text">
                            <DetailButton>
                                <template #title>Detail Kemampuan - Periode {{ tryout.periode }}</template>
                                <div class="relative overflow-x-auto max-h-72 overflow-y-auto my-4">
                                    <table class="w-full text-sm font-inter border-collapse border-spacing-0">
                                        <thead class="sticky top-0 z-20 bg-bgtheader text-theadtext uppercase">
                                            <tr>
                                                <th colspan="2"
                                                    class="absolute top-0 left-0 w-full h-[1px] bg-tborder z-0"></th>
                                            </tr>
                                            <!-- Header utama -->
                                            <tr class="relative text-center">
                                                <th class="thead-text px-2 py-1 border border-tborder">Nama Kemampuan
                                                </th>
                                                <th class="thead-text px-2 py-1 border border-tborder">Nilai</th>
                                                <th colspan="2"
                                                    class="absolute bottom-0 left-0 w-full h-[0.5px] bg-tborder z-0">
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="kemampuan in tryout.jenis_kemampuan"
                                                :key="kemampuan.id_kemampuan">
                                                <td class="tbody-text px-2 py-1 border border-tborder text-center">
                                                    {{ kemampuan.nama_kemampuan }}
                                                </td>
                                                <td class="tbody-text px-2 py-1 border border-tborder text-center">
                                                    {{ kemampuan.pivot.nilai_kemampuan }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </DetailButton>
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="3" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">
                            Tidak ada data tryout.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <Pagination :paginator="tryouts" />
        </div>
    </div>
</template>
