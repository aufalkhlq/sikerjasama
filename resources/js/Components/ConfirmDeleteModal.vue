<template>
    <Modal :show="show" @close="$emit('close')">
        <template #title>
            <h3 class="text-lg font-medium text-gray-900">
                Confirm Deletion
            </h3>
        </template>
        <template #body>
            <p>Are you sure you want to delete this item? This action cannot be undone.</p>
        </template>
        <template #footer>
            <button @click="$emit('close')" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                Cancel
            </button>
            <button @click="$emit('confirm')" class="px-4 py-2 text-white bg-red-600 rounded-md hover:bg-red-700">
                Delete
            </button>
        </template>
    </Modal>
</template>

<script setup>
import Modal from '@/Components/Modal.vue';

defineProps({
    show: Boolean,
});

defineEmits(['close', 'confirm']);
</script>

