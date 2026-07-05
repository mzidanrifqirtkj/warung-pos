<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'

defineOptions({ layout: AuthLayout })

defineProps({ errors: Object })

const form = ref({ email: '', password: '', remember: false })
const processing = ref(false)

function submit() {
    processing.value = true
    router.post('/login', form.value, {
        onFinish: () => { processing.value = false },
    })
}
</script>

<template>
    <Head title="Login" />

    <h2 class="mb-6 text-xl font-semibold text-gray-900">Masuk ke akun Anda</h2>

    <form class="space-y-4" @submit.prevent="submit">
        <div>
            <label class="label" for="email">Email</label>
            <input
                id="email"
                v-model="form.email"
                type="email"
                class="input mt-1"
                autocomplete="email"
                required
                autofocus
            />
            <p v-if="errors?.email" class="mt-1 text-xs text-red-600">{{ errors.email }}</p>
        </div>

        <div>
            <label class="label" for="password">Password</label>
            <input
                id="password"
                v-model="form.password"
                type="password"
                class="input mt-1"
                autocomplete="current-password"
                required
            />
            <p v-if="errors?.password" class="mt-1 text-xs text-red-600">{{ errors.password }}</p>
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600" />
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full" :disabled="processing">
            {{ processing ? 'Masuk...' : 'Masuk' }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Belum punya akun?
        <Link href="/register" class="text-blue-600 hover:underline">Daftar</Link>
    </p>
</template>
