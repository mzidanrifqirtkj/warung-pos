<script setup>
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-600 to-blue-800 p-4">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-white">Toko POS</h1>
                <p class="mt-1 text-blue-200 text-sm">Point of Sale System</p>
            </div>
            <div class="card p-8">
                <slot />
            </div>
        </div>
    </div>
</template>
