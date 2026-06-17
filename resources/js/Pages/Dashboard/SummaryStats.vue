<template>
    <div class="bg-white rounded-xl shadow p-4 md:p-6">
        <h3 class="font-semibold text-lg mb-4">Ringkasan Pengajuan Kerjasama</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <div
                v-for="(item, i) in items"
                :key="i"
                class="relative rounded-xl border border-gray-100 shadow-sm"
                :class="item.bg"
            >
                <!-- left accent -->
                <span
                    class="absolute inset-y-0 left-0 w-1 rounded-l-xl"
                    :class="item.accent"
                />
                <div class="flex items-center gap-3 p-4">
                    <!-- icon circle -->
                    <div
                        class="w-10 h-10 rounded-full flex items-center justify-center"
                        :class="item.iconBg"
                    >
                        <span class="material-icons text-white text-xl">{{ item.icon }}</span>
                    </div>

                    <div class="flex-1">
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-bold leading-none">{{ item.value }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-0.5">{{ item.label }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    // array of: { label, value, icon, bg, iconBg, accent }
    items: { type: Array, required: true }
})
</script>
