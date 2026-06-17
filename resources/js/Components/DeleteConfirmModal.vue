<template>
    <Modal :show="show" size="md" @close="onClose">
        <template #title>
            <div class="text-lg font-semibold">Konfirmasi Hapus</div>
        </template>
        <template #body>
            <div class="py-2 text-gray-700">
                {{ message || 'Apakah Anda yakin ingin menghapus data ini?' }}
            </div>
        </template>
        <template #footer>
            <button @click="onClose" class="px-4 py-2 mr-2 rounded bg-gray-200 hover:bg-gray-300">Batal</button>
            <button @click="onConfirm" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Hapus</button>
        </template>
    </Modal>
</template>

<script setup>
import Modal from '@/Components/Modal.vue'
const props = defineProps({
    show: Boolean,
    message: String
})
const emit = defineEmits(['close', 'confirm'])
function onClose() {
    emit('close')
}
function onConfirm() {
    emit('confirm')
}
</script>

