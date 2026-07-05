<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import Modal from '@/Components/Modal.vue'

defineOptions({ layout: AppLayout })

const props = defineProps({
    products: Object,
})

const showAdjust = ref(false)
const adjustForm = ref({ product_id: '', quantity: 1, type: 'in', note: '' })

function openAdjust(product) {
    adjustForm.value = { product_id: product.id, quantity: 1, type: 'in', note: '' }
    showAdjust.value = true
}

function submitAdjust() {
    router.post('/inventory/adjustment', adjustForm.value, {
        onSuccess: () => { showAdjust.value = false },
    })
}

const headers = [
    { key: 'sku',       label: 'SKU' },
    { key: 'name',      label: 'Produk' },
    { key: 'stock',     label: 'Stok' },
    { key: 'min_stock', label: 'Min Stok' },
    { key: 'status',    label: 'Status' },
    { key: 'actions',   label: '' },
]
</script>

<template>
    <Head title="Inventori" />

    <div class="space-y-4">
        <h1 class="text-xl font-semibold text-gray-900">Inventori</h1>

        <DataTable :headers="headers" :rows="products?.data ?? []">
            <template #default="{ rows }">
                <tr v-for="p in rows" :key="p.id" class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm font-mono text-gray-600">{{ p.sku }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ p.name }}</td>
                    <td class="px-4 py-3 text-sm font-semibold" :class="p.stock <= p.min_stock ? 'text-red-600' : 'text-gray-900'">
                        {{ p.stock }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ p.min_stock }}</td>
                    <td class="px-4 py-3">
                        <span v-if="p.stock <= 0" class="badge-red">Habis</span>
                        <span v-else-if="p.stock <= p.min_stock" class="badge-yellow">Rendah</span>
                        <span v-else class="badge-green">OK</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <button class="btn-secondary btn-sm" @click="openAdjust(p)">Sesuaikan</button>
                    </td>
                </tr>
            </template>
        </DataTable>

        <div v-if="products?.last_page > 1" class="flex justify-end gap-2">
            <Link v-if="products.prev_page_url" :href="products.prev_page_url" class="btn-secondary btn-sm">&larr; Prev</Link>
            <Link v-if="products.next_page_url" :href="products.next_page_url" class="btn-secondary btn-sm">Next &rarr;</Link>
        </div>
    </div>

    <Modal :show="showAdjust" title="Penyesuaian Stok" @close="showAdjust = false">
        <form class="space-y-4" @submit.prevent="submitAdjust">
            <div>
                <label class="label">Jenis</label>
                <select v-model="adjustForm.type" class="input mt-1">
                    <option value="in">Masuk (Tambah)</option>
                    <option value="out">Keluar (Kurang)</option>
                    <option value="adjustment">Koreksi</option>
                </select>
            </div>
            <div>
                <label class="label">Jumlah</label>
                <input v-model="adjustForm.quantity" type="number" min="1" class="input mt-1" required />
            </div>
            <div>
                <label class="label">Catatan</label>
                <textarea v-model="adjustForm.note" rows="2" class="input mt-1" />
            </div>
        </form>
        <template #footer>
            <div class="flex justify-end gap-3">
                <button class="btn-secondary" @click="showAdjust = false">Batal</button>
                <button class="btn-primary" @click="submitAdjust">Simpan</button>
            </div>
        </template>
    </Modal>
</template>
