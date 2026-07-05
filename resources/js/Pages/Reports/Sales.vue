<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineOptions({ layout: AppLayout })

const props = defineProps({
    summary: Array,
    daily: Array,
    from: String,
    to: String,
    lowStock: Array,
    totalCostValue: Number,
    totalSellValue: Number,
})

const dateFrom = ref(props.from)
const dateTo = ref(props.to)

function filter() {
    router.get('/reports/sales', { from: dateFrom.value, to: dateTo.value }, { preserveState: true })
}

const totalRevenue = computed(() =>
    (props.summary ?? []).reduce((s, r) => s + parseFloat(r.total_revenue ?? 0), 0)
)

const totalTrx = computed(() =>
    (props.summary ?? []).reduce((s, r) => s + parseInt(r.total_transactions ?? 0), 0)
)

function formatRp(n) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n)
}
</script>

<template>
    <Head title="Laporan Penjualan" />

    <div class="space-y-6">
        <div class="flex flex-wrap items-end gap-3">
            <h1 class="mr-auto text-xl font-semibold text-gray-900">Laporan Penjualan</h1>
            <div class="flex items-end gap-2">
                <div>
                    <label class="label text-xs">Dari</label>
                    <input v-model="dateFrom" type="date" class="input mt-1 text-sm" />
                </div>
                <div>
                    <label class="label text-xs">Sampai</label>
                    <input v-model="dateTo" type="date" class="input mt-1 text-sm" />
                </div>
                <button class="btn-primary" @click="filter">Filter</button>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="card p-4">
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ totalTrx }}</p>
            </div>
            <div class="card p-4">
                <p class="text-sm text-gray-500">Total Pendapatan</p>
                <p class="mt-1 text-2xl font-bold text-blue-600">{{ formatRp(totalRevenue) }}</p>
            </div>
            <div class="card p-4">
                <p class="text-sm text-gray-500">Nilai Stok (Jual)</p>
                <p class="mt-1 text-2xl font-bold text-green-600">{{ formatRp(totalSellValue ?? 0) }}</p>
            </div>
        </div>

        <!-- Per Payment Method -->
        <div class="card overflow-hidden">
            <div class="border-b border-gray-100 px-5 py-3">
                <h2 class="text-sm font-semibold text-gray-700">Ringkasan per Metode Pembayaran</h2>
            </div>
            <table class="min-w-full divide-y divide-gray-50">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Metode</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Transaksi</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    <tr v-if="!summary?.length">
                        <td colspan="3" class="py-8 text-center text-sm text-gray-400">Tidak ada data.</td>
                    </tr>
                    <tr v-for="row in summary" :key="row.payment_method" class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm font-medium capitalize text-gray-900">{{ row.payment_method }}</td>
                        <td class="px-5 py-3 text-right text-sm text-gray-700">{{ row.total_transactions }}</td>
                        <td class="px-5 py-3 text-right text-sm font-semibold text-gray-900">{{ formatRp(row.total_revenue) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Daily -->
        <div class="card overflow-hidden">
            <div class="border-b border-gray-100 px-5 py-3">
                <h2 class="text-sm font-semibold text-gray-700">Penjualan Harian</h2>
            </div>
            <table class="min-w-full divide-y divide-gray-50">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Tanggal</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Transaksi</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    <tr v-if="!daily?.length">
                        <td colspan="3" class="py-8 text-center text-sm text-gray-400">Tidak ada data.</td>
                    </tr>
                    <tr v-for="d in daily" :key="d.date" class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm text-gray-700">{{ d.date }}</td>
                        <td class="px-5 py-3 text-right text-sm text-gray-700">{{ d.transactions }}</td>
                        <td class="px-5 py-3 text-right text-sm font-medium text-gray-900">{{ formatRp(d.revenue) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Low Stock -->
        <div v-if="lowStock?.length" class="card overflow-hidden">
            <div class="border-b border-gray-100 px-5 py-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700">Stok Rendah</h2>
                <span class="badge-red">{{ lowStock.length }} produk</span>
            </div>
            <table class="min-w-full divide-y divide-gray-50">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Produk</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Stok</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Min</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    <tr v-for="p in lowStock" :key="p.id" class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm text-gray-900">{{ p.name }} <span class="text-gray-400 text-xs">({{ p.sku }})</span></td>
                        <td class="px-5 py-3 text-right text-sm font-semibold text-red-600">{{ p.stock }}</td>
                        <td class="px-5 py-3 text-right text-sm text-gray-500">{{ p.min_stock }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
