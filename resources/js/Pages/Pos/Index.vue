<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineOptions({ layout: AppLayout })

const props = defineProps({
    products: Array,
})

const cart = ref([])
const search = ref('')
const paymentMethod = ref('cash')
const paid = ref(0)
const note = ref('')
const processing = ref(false)

const filtered = computed(() => {
    if (!search.value) return props.products ?? []
    const q = search.value.toLowerCase()
    return (props.products ?? []).filter(p =>
        p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q) || (p.barcode ?? '').includes(q)
    )
})

const subtotal = computed(() => cart.value.reduce((s, i) => s + i.qty * i.price, 0))
const change = computed(() => paid.value - subtotal.value)

function addToCart(product) {
    const existing = cart.value.find(i => i.id === product.id)
    if (existing) {
        existing.qty++
    } else {
        cart.value.push({ id: product.id, name: product.name, price: product.selling_price, qty: 1 })
    }
}

function removeFromCart(index) {
    cart.value.splice(index, 1)
}

function clearCart() {
    cart.value = []
    paid.value = 0
    note.value = ''
}

function checkout() {
    if (!cart.value.length) return
    processing.value = true
    router.post('/pos/orders', {
        payment_method: paymentMethod.value,
        paid: paid.value,
        note: note.value,
        items: cart.value.map(i => ({
            product_id: i.id,
            quantity: i.qty,
            unit_price: i.price,
        })),
    }, {
        onSuccess: () => {
            clearCart()
            processing.value = false
        },
        onError: () => { processing.value = false },
    })
}

function formatRp(n) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n)
}
</script>

<template>
    <Head title="POS Kasir" />

    <div class="flex h-[calc(100vh-8rem)] gap-4 overflow-hidden">
        <!-- Product Grid -->
        <div class="flex flex-1 flex-col overflow-hidden">
            <div class="mb-3">
                <input v-model="search" class="input" placeholder="Cari produk / barcode..." />
            </div>
            <div class="flex-1 overflow-y-auto">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                    <button
                        v-for="p in filtered"
                        :key="p.id"
                        class="card flex flex-col items-start gap-1 p-3 text-left transition hover:ring-blue-400 hover:ring-2 active:scale-95 disabled:opacity-40"
                        :disabled="p.stock <= 0"
                        @click="addToCart(p)"
                    >
                        <span class="text-sm font-medium text-gray-900 leading-tight">{{ p.name }}</span>
                        <span class="text-xs text-gray-400">{{ p.sku }}</span>
                        <div class="mt-auto flex w-full items-end justify-between">
                            <span class="text-sm font-semibold text-blue-600">{{ formatRp(p.selling_price) }}</span>
                            <span class="text-xs" :class="p.stock <= 0 ? 'text-red-500' : 'text-gray-400'">
                                {{ p.stock <= 0 ? 'Habis' : `Stok: ${p.stock}` }}
                            </span>
                        </div>
                    </button>
                </div>
                <p v-if="!filtered.length" class="py-12 text-center text-sm text-gray-400">Produk tidak ditemukan.</p>
            </div>
        </div>

        <!-- Cart Panel -->
        <div class="flex w-80 shrink-0 flex-col card overflow-hidden">
            <div class="border-b border-gray-100 px-4 py-3">
                <h2 class="font-semibold text-gray-900">Keranjang</h2>
            </div>

            <!-- Items -->
            <div class="flex-1 overflow-y-auto px-4 py-3 space-y-2">
                <div v-if="!cart.length" class="py-8 text-center text-sm text-gray-400">Keranjang kosong</div>
                <div
                    v-for="(item, i) in cart"
                    :key="item.id"
                    class="flex items-center gap-3"
                >
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ item.name }}</p>
                        <p class="text-xs text-gray-500">{{ formatRp(item.price) }} × {{ item.qty }}</p>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button class="h-6 w-6 rounded bg-gray-100 text-sm hover:bg-gray-200" @click="item.qty > 1 ? item.qty-- : removeFromCart(i)">−</button>
                        <span class="w-6 text-center text-sm font-medium">{{ item.qty }}</span>
                        <button class="h-6 w-6 rounded bg-gray-100 text-sm hover:bg-gray-200" @click="item.qty++">+</button>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="border-t border-gray-100 px-4 py-3 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-semibold text-gray-900">{{ formatRp(subtotal) }}</span>
                </div>

                <select v-model="paymentMethod" class="input text-sm">
                    <option value="cash">Tunai</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                    <option value="credit">Kredit</option>
                </select>

                <div v-if="paymentMethod === 'cash'">
                    <label class="label text-xs">Uang Diterima</label>
                    <input v-model.number="paid" type="number" min="0" class="input mt-1 text-sm" />
                    <p v-if="paid >= subtotal && subtotal > 0" class="mt-1 text-xs text-green-600">
                        Kembalian: {{ formatRp(change) }}
                    </p>
                </div>

                <textarea v-model="note" rows="2" class="input text-sm" placeholder="Catatan (opsional)" />

                <button
                    class="btn-primary w-full"
                    :disabled="!cart.length || processing || (paymentMethod === 'cash' && paid < subtotal)"
                    @click="checkout"
                >
                    {{ processing ? 'Memproses...' : 'Bayar ' + formatRp(subtotal) }}
                </button>
                <button v-if="cart.length" class="btn-secondary w-full" @click="clearCart">Kosongkan</button>
            </div>
        </div>
    </div>
</template>
