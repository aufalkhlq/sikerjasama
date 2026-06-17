<script setup>
const emit = defineEmits(['open'])

const props = defineProps({
    title: String,
    partner: String,
    progress: { type: Number, default: 0 }
})

function onClick() {
    emit('open', {
        title: props.title,
        partner: props.partner,
        progress: props.progress
    })
}
</script>

<template>
    <article
        class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 cursor-pointer"
        @click="onClick"
    >
        <h3 class="font-extrabold text-gray-800 text-[18px]">
            {{ title }}
        </h3>
        <p class="text-gray-500 mt-1">{{ partner }}</p>

        <div class="mt-4">
            <div class="flex justify-between text-sm mb-1">
                <span>Progress</span>
                <span class="text-blue-600 font-semibold">{{ progress }}%</span>
            </div>
            <div class="h-2 bg-gray-200 rounded-full">
                <div
                    class="h-full bg-blue-600"
                    :style="{ width: progress + '%' }"
                ></div>
            </div>
        </div>
    </article>
</template>
