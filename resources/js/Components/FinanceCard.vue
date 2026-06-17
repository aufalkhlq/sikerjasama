<script setup>
const props = defineProps({
    title: String,
    partner: String,
    progress: { type: Number, default: 100 }
})

const emit = defineEmits(['lapor'])
</script>

<template>
    <article class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <h3 class="font-extrabold text-gray-800 text-[18px] leading-snug">
            {{ title }}
        </h3>
        <p class="text-gray-500 mt-1">{{ partner }}</p>

        <div class="mt-3 flex items-center justify-between text-sm">
            <div class="inline-flex items-center gap-2 text-emerald-700">
                <span class="material-icons text-[18px]">check_circle</span>
                <span class="font-semibold">Selesai</span>
            </div>
            <span class="text-emerald-700 font-semibold">{{ progress }}%</span>
        </div>

        <div class="h-2 bg-gray-200 rounded-full overflow-hidden mt-1.5">
            <div
                class="h-full bg-emerald-600 rounded-full"
                :style="{ width: progress + '%' }"
            ></div>
        </div>

        <button
            type="button"
            class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 text-white font-semibold py-2.5"
            @click="emit('lapor', { title, partner, progress })"
        >
            <span class="material-icons text-[18px]">description</span>
            Lapor Keuangan
        </button>
    </article>
</template>
