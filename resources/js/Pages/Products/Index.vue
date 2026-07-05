<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Modal from '@/Components/Modal.vue'
import DataTable from '@/Components/DataTable.vue'

defineOptions({ layout: AppLayout })

const props = defineProps({
    products: Object,
})

const search = ref('')
const showForm = ref(false)
const editing = ref(null)

const form = ref({
    name: '',
    sku: '',
    selling_price: '',
    cost_price: '',
    stock: 0,
    min_stock: 0,
    is_active: true,
})

const headers = [
    { key: 'sku',           label: 'SKU' },
    { key: 'name',          label: 'Nama Produk' },
    { key: 'selling_price', label: 'Harga Jual' },
    { key: 'stock',         label: 'Stok' },
    { key: 'is_active',     label: 'Status' },
    { key: 'actions',       label: '' },
]

function openCreate() {
    editing.value = null
    form.value = { name: '', sku: '', selling_price: '', cost_price: '', stock: 0, min_stock: 0, is_active: true }
    showForm.value = true
}

function openEdit(product) {
    editing.value = product
    form.value = { ...product }
    showForm.value = true
}

function save() {
    if (editing.value) {
        router.put(`/products/${editing.value.id}`, form.value, {
            onSuccess: () => { showForm.value = false },
        })
    } else {
        router.post('/products', form.value, {
            onSuccess: () => { showForm.value = false },
        })
    }
}

function destroy(product) {
    if (confirm(`Hapus produk "${product.name}"?`)) {
        router.delete(`/products/${product.id}`)
    }
}

function formatRp(n) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n)
}
</script>

<template>
    <Head title="Produk" />

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-900">Produk</h1>
            <button class="btn-primary" @click="openCreate">+ Tambah Produk</button>
        </div>

        <div class="card p-4">
            <input v-model="search" class="input max-w-xs" placeholder="Cari produk..." />
        </div>

        <DataTable :headers="headers" :rows="products?.data ?? []">
            <template #default="{ rows }">
                <tr v-for="p in rows" :key="p.id" class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm font-mono text-gray-600">{{ p.sku }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ p.name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ formatRp(p.selling_price) }}</td>
                    <td class="px-4 py-3 text-sm" :class="p.stock <= p.min_stock ? 'text-red-600 font-semibold' : 'text-gray-700'">
                        {{ p.stock }}
                    </td>
                    <td class="px-4 py-3">
                        <span :class="p.is_active ? 'badge-green' : 'badge-gray'">
                            {{ p.is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button class="btn-secondary btn-sm" @click="openEdit(p)">Edit</button>
                            <button class="btn-danger btn-sm" @click="destroy(p)">Hapus</button>
                        </div>
                    </td>
                </tr>
            </template>
        </DataTable>

        <!-- Pagination -->
        <div v-if="products?.last_page > 1" class="flex items-center justify-between">
            <p class="text-sm text-gray-600">{{ products.from }}–{{ products.to }} dari {{ products.total }}</p>
            <div class="flex gap-2">
                <Link v-if="products.prev_page_url" :href="products.prev_page_url" class="btn-secondary btn-sm">
                    &larr; Prev
                </Link>
                <Link v-if="products.next_page_url" :href="products.next_page_url" class="btn-secondary btn-sm">
                    Next &rarr;
                </Link>
            </div>
        </div>
    </div>

    <!-- Product Form Modal -->
    <Modal :show="showForm" :title="editing ? 'Edit Produk' : 'Tambah Produk'" @close="showForm = false">
        <form class="space-y-4" @submit.prevent="save">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Nama Produk *</label>
                    <input v-model="form.name" class="input mt-1" required />
                </div>
                <div>
                    <label class="label">SKU *</label>
                    <input v-model="form.sku" class="input mt-1" required />
                </div>
                <div>
                    <label class="label">Harga Jual *</label>
                    <input v-model="form.selling_price" type="number" min="0" class="input mt-1" required />
                </div>
                <div>
                    <label class="label">Harga Beli</label>
                    <input v-model="form.cost_price" type="number" min="0" class="input mt-1" />
                </div>
                <div>
                    <label class="label">Stok Awal</label>
                    <input v-model="form.stock" type="number" min="0" class="input mt-1" />
                </div>
                <div>
                    <label class="label">Stok Minimum</label>
                    <input v-model="form.min_stock" type="number" min="0" class="input mt-1" />
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600" />
                Produk Aktif
            </label>
        </form>
        <template #footer>
            <div class="flex justify-end gap-3">
                <button class="btn-secondary" @click="showForm = false">Batal</button>
                <button class="btn-primary" @click="save">Simpan</button>
            </div>
        </template>
    </Modal>
</template>
