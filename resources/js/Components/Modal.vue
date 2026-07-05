<script setup>
const props = defineProps({
    show: { type: Boolean, default: false },
    title: String,
    size: { type: String, default: 'md' },
})
const emit = defineEmits(['close'])

const sizes = {
    sm: 'max-w-sm',
    md: 'max-w-lg',
    lg: 'max-w-2xl',
    xl: 'max-w-4xl',
}
</script>

<template>
    <Transition name="modal">
        <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900/50" @click="emit('close')" />
            <div class="relative w-full rounded-xl bg-white shadow-xl" :class="sizes[size]">
                <div v-if="title" class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">{{ title }}</h3>
                    <button class="text-gray-400 hover:text-gray-600" @click="emit('close')">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                        </svg>
                    </button>
                </div>
                <div class="px-6 py-4">
                    <slot />
                </div>
                <div v-if="$slots.footer" class="border-t border-gray-100 px-6 py-4">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: opacity 0.2s; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
</style>
