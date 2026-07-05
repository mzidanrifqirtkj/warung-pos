<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineOptions({ layout: AppLayout })

const props = defineProps({
    stats: Object,
    recentSales: Array,
    lowStock: Array,
})

function formatRp(n) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n ?? 0)
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="space-y-6">
        <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>

        <!-- KPI -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="card p-5">
                <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ formatRp(stats?.today_revenue) }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ stats?.today_count ?? 0 }} transaksi</p>
            </div>
            <div class="card p-5">
                <p class="text-sm text-gray-500">Penjualan Bulan Ini</p>
                <p class="mt-1 text-2xl font-bold text-blue-600">{{ formatRp(stats?.month_revenue) }}</p>
            </div>
            <div class="card p-5">
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ stats?.total_products ?? 0 }}</p>
            </div>
            <div class="card p-5">
                <p class="text-sm text-gray-500">Stok Rendah</p>
                <p class="mt-1 text-2xl font-bold" :class="(stats?.low_stock_count ?? 0) > 0 ? 'text-red-600' : 'text-gray-900'">
                    {{ stats?.low_stock_count ?? 0 }}
                </p>
                <Link href="/inventory" class="text-xs text-blue-600 hover:underline mt-1 block">Lihat semua &rarr;</Link>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="flex flex-wrap gap-3">
            <Link href="/pos" class="btn-primary">Buka Kasir</Link>
            <Link href="/products" class="btn-secondary">Kelola Produk</Link>
            <Link href="/reports/sales" class="btn-secondary">Lihat Laporan</Link>
        </div>

        <!-- Recent sales + low stock side by side -->
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <!-- Recent sales -->
            <div class="card overflow-hidden">
                <div class="border-b border-gray-100 px-5 py-3">
                    <h2 class="text-sm font-semibold text-gray-700">Penjualan Terakhir</h2>
                </div>
                <table class="min-w-full divide-y divide-gray-50">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Invoice</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 bg-white">
                        <tr v-if="!recentSales?.length">
                            <td colspan="3" class="py-6 text-center text-sm text-gray-400">Belum ada penjualan.</td>
                        </tr>
                        <tr v-for="s in recentSales" :key="s.id" class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm font-mono text-gray-600">{{ s.invoice_no }}</td>
                            <td class="px-4 py-2 text-right text-sm font-medium text-gray-900">{{ formatRp(s.total) }}</td>
                            <td class="px-4 py-2 text-right">
                                <span class="badge-green">{{ s.status }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Low stock -->
            <div class="card overflow-hidden">
                <div class="border-b border-gray-100 px-5 py-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-700">Stok Rendah</h2>
                    <Link href="/inventory" class="text-xs text-blue-600 hover:underline">Lihat semua</Link>
                </div>
                <table class="min-w-full divide-y divide-gray-50">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 bg-white">
                        <tr v-if="!lowStock?.length">
                            <td colspan="2" class="py-6 text-center text-sm text-gray-400">Semua stok aman.</td>
                        </tr>
                        <tr v-for="p in lowStock" :key="p.id" class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-900">{{ p.name }}</td>
                            <td class="px-4 py-2 text-right text-sm font-semibold text-red-600">{{ p.stock }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
