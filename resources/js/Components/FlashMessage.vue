<script setup>
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const flash = computed(() => usePage().props.flash ?? {})
</script>

<template>
    <div class="mb-4 space-y-2">
        <div v-if="flash.success" class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200">
            {{ flash.success }}
        </div>
        <div v-if="flash.error" class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
            {{ flash.error }}
        </div>
    </div>
</template>
