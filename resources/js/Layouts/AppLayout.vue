<script setup>
import { ref, computed } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import Sidebar from '@/Components/Sidebar.vue'
import Navbar from '@/Components/Navbar.vue'
import FlashMessage from '@/Components/FlashMessage.vue'

const page = usePage()
const sidebarOpen = ref(false)
const auth = computed(() => page.props.auth)
</script>

<template>
    <div class="flex h-full min-h-screen bg-gray-50">
        <Sidebar :open="sidebarOpen" @close="sidebarOpen = false" />

        <div class="flex flex-1 flex-col overflow-hidden">
            <Navbar :auth="auth" @toggle-sidebar="sidebarOpen = !sidebarOpen" />

            <main class="flex-1 overflow-y-auto p-4 sm:p-6">
                <FlashMessage />
                <slot />
            </main>
        </div>
    </div>
</template>
