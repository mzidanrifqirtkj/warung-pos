<script setup>
defineProps({
    headers: { type: Array, required: true },
    rows: { type: Array, default: () => [] },
    loading: Boolean,
    emptyText: { type: String, default: 'Tidak ada data.' },
})
</script>

<template>
    <div class="overflow-x-auto rounded-xl ring-1 ring-gray-100">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50">
                <tr>
                    <th
                        v-for="h in headers"
                        :key="h.key ?? h"
                        class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"
                    >
                        {{ h.label ?? h }}
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                <tr v-if="loading">
                    <td :colspan="headers.length" class="py-10 text-center text-sm text-gray-400">Memuat...</td>
                </tr>
                <tr v-else-if="!rows.length">
                    <td :colspan="headers.length" class="py-10 text-center text-sm text-gray-400">{{ emptyText }}</td>
                </tr>
                <template v-else>
                    <slot :rows="rows" />
                </template>
            </tbody>
        </table>
    </div>
</template>
