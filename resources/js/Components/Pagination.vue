<template>
    <div v-if="data" class="flex justify-between items-center mt-4 p-6 bg-white border rounded shadow-sm">
        <!-- Info -->
        <div class="text-sm text-gray-600">
            Menampilkan {{ data.from }}–{{ data.to }} dari {{ data.total }} data
        </div>

        <!-- Buttons -->
        <div class="flex space-x-1">
            <button
                v-for="link in data.links"
                :key="link.label"
                v-html="link.label"
                @click="onClick(link.url)"
                :disabled="!link.url"
                :class="[
          'px-3 py-1 border rounded transition',
          link.active
            ? 'bg-blue-600 text-white border-blue-600'
            : 'bg-white text-gray-700 hover:bg-gray-100',
          !link.url ? 'opacity-50 cursor-not-allowed' : ''
        ]"
            ></button>
        </div>
    </div>
</template>

<script setup>
const emit = defineEmits(['navigate'])

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
})

function onClick(url) {
    if (!url) return
    emit('navigate', url)
}
</script>
