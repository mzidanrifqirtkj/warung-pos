<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'

defineOptions({ layout: AuthLayout })

defineProps({ errors: Object })

const form = ref({ name: '', email: '', password: '', password_confirmation: '' })
const processing = ref(false)

function submit() {
    processing.value = true
    router.post('/register', form.value, {
        onFinish: () => { processing.value = false },
    })
}
</script>

<template>
    <Head title="Daftar" />

    <h2 class="mb-6 text-xl font-semibold text-gray-900">Buat akun baru</h2>

    <form class="space-y-4" @submit.prevent="submit">
        <div>
            <label class="label">Nama</label>
            <input v-model="form.name" class="input mt-1" required autofocus />
            <p v-if="errors?.name" class="mt-1 text-xs text-red-600">{{ errors.name }}</p>
        </div>
        <div>
            <label class="label">Email</label>
            <input v-model="form.email" type="email" class="input mt-1" required />
            <p v-if="errors?.email" class="mt-1 text-xs text-red-600">{{ errors.email }}</p>
        </div>
        <div>
            <label class="label">Password</label>
            <input v-model="form.password" type="password" class="input mt-1" required />
            <p v-if="errors?.password" class="mt-1 text-xs text-red-600">{{ errors.password }}</p>
        </div>
        <div>
            <label class="label">Konfirmasi Password</label>
            <input v-model="form.password_confirmation" type="password" class="input mt-1" required />
        </div>

        <button type="submit" class="btn-primary w-full" :disabled="processing">
            {{ processing ? 'Mendaftar...' : 'Daftar' }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Sudah punya akun?
        <Link href="/login" class="text-blue-600 hover:underline">Masuk</Link>
    </p>
</template>
