<script setup>
import { router } from '@inertiajs/vue3'

defineProps({ auth: Object })
const emit = defineEmits(['toggle-sidebar'])

function logout() {
    router.post('/logout')
}
</script>

<template>
    <header class="flex h-16 shrink-0 items-center gap-4 border-b border-gray-200 bg-white px-4 sm:px-6">
        <!-- Hamburger -->
        <button class="lg:hidden -ml-1 p-1 text-gray-500 hover:text-gray-700" @click="emit('toggle-sidebar')">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="flex flex-1 items-center justify-end gap-4">
            <!-- User menu -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium text-gray-900">{{ auth?.user?.name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ auth?.user?.role ?? 'user' }}</p>
                </div>
                <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-medium">
                    {{ auth?.user?.name?.[0]?.toUpperCase() ?? '?' }}
                </div>
                <button class="text-sm text-gray-500 hover:text-gray-700" @click="logout">Logout</button>
            </div>
        </div>
    </header>
</template>
