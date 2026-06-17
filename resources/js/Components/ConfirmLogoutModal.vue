<template>
    <div v-if="show" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-1/3">
            <h2 class="text-lg font-bold mb-4">Confirm Logout</h2>
            <p>Are you sure you want to log out?</p>
            <div class="mt-6 flex justify-end">
                <button @click="$emit('close')" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">No</button>
                <button @click="$emit('confirm')" class="px-4 py-2 text-white bg-red-600 rounded hover:bg-red-700">Yes, Logout</button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    show: Boolean,
});

defineEmits(['close', 'confirm']);
</script>

