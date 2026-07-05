<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import Modal from '@/Components/Modal.vue'

defineOptions({ layout: AppLayout })

const props = defineProps({
    customers: Object,
})

const showForm = ref(false)
const editing = ref(null)
const form = ref({ name: '', phone: '', email: '', address: '' })

function openCreate() {
    editing.value = null
    form.value = { name: '', phone: '', email: '', address: '' }
    showForm.value = true
}

function openEdit(c) {
    editing.value = c
    form.value = { name: c.name, phone: c.phone ?? '', email: c.email ?? '', address: c.address ?? '' }
    showForm.value = true
}

function save() {
    if (editing.value) {
        router.put(`/customers/${editing.value.id}`, form.value, { onSuccess: () => { showForm.value = false } })
    } else {
        router.post('/customers', form.value, { onSuccess: () => { showForm.value = false } })
    }
}

function destroy(c) {
    if (confirm(`Hapus pelanggan "${c.name}"?`)) router.delete(`/customers/${c.id}`)
}

const headers = [
    { key: 'name',  label: 'Nama' },
    { key: 'phone', label: 'Telepon' },
    { key: 'email', label: 'Email' },
    { key: 'actions', label: '' },
]
</script>

<template>
    <Head title="Pelanggan" />

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-900">Pelanggan</h1>
            <button class="btn-primary" @click="openCreate">+ Tambah Pelanggan</button>
        </div>

        <DataTable :headers="headers" :rows="customers?.data ?? []">
            <template #default="{ rows }">
                <tr v-for="c in rows" :key="c.id" class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ c.name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ c.phone ?? '—' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ c.email ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button class="btn-secondary btn-sm" @click="openEdit(c)">Edit</button>
                            <button class="btn-danger btn-sm" @click="destroy(c)">Hapus</button>
                        </div>
                    </td>
                </tr>
            </template>
        </DataTable>

        <div v-if="customers?.last_page > 1" class="flex justify-end gap-2">
            <Link v-if="customers.prev_page_url" :href="customers.prev_page_url" class="btn-secondary btn-sm">&larr; Prev</Link>
            <Link v-if="customers.next_page_url" :href="customers.next_page_url" class="btn-secondary btn-sm">Next &rarr;</Link>
        </div>
    </div>

    <Modal :show="showForm" :title="editing ? 'Edit Pelanggan' : 'Tambah Pelanggan'" @close="showForm = false">
        <form class="space-y-4" @submit.prevent="save">
            <div>
                <label class="label">Nama *</label>
                <input v-model="form.name" class="input mt-1" required />
            </div>
            <div>
                <label class="label">Telepon</label>
                <input v-model="form.phone" type="tel" class="input mt-1" />
            </div>
            <div>
                <label class="label">Email</label>
                <input v-model="form.email" type="email" class="input mt-1" />
            </div>
            <div>
                <label class="label">Alamat</label>
                <textarea v-model="form.address" rows="2" class="input mt-1" />
            </div>
        </form>
        <template #footer>
            <div class="flex justify-end gap-3">
                <button class="btn-secondary" @click="showForm = false">Batal</button>
                <button class="btn-primary" @click="save">Simpan</button>
            </div>
        </template>
    </Modal>
</template>
