<template>
    <AppLayout title="Field of Cooperation">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Field of Cooperation
            </h2>
        </template>

        <div class="py-0">
            <div class="w-full">
                <div class="bg-white overflow-hidden shadow-xl">
                    <div>
                        <div class="flex justify-between items-center mb-4 px-6 pt-6">
                            <button @click="openModal()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Create New
                            </button>
                            <div class="w-1/4">
                                <input type="text" v-model="search" @input="searchItems" placeholder="Search..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-if="fieldOfCooperations.data.length === 0">
                                        <td colspan="2" class="px-6 py-16 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2a4 4 0 004 4h14a4 4 0 004-4v-2a4 4 0 00-4-4h-1a4 4 0 00-4 4v2" />
                                                </svg>
                                                <div class="text-lg text-gray-400 font-semibold mb-1">No data found</div>
                                                <div class="text-sm text-gray-300">Try adjusting your search or add a new entry.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-for="item in fieldOfCooperations.data" :key="item.id">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ item.name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button @click="openModal(item)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
                                            <button @click="confirmDelete(item.id)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-sm text-gray-700">
                                Showing {{ fieldOfCooperations.from }} to {{ fieldOfCooperations.to }} of {{ fieldOfCooperations.total }} results
                            </span>
                            <div class="flex">
                                <Link v-if="fieldOfCooperations.prev_page_url" :href="fieldOfCooperations.prev_page_url" class="px-3 py-1 border rounded-l-md bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Previous
                                </Link>
                                <Link v-if="fieldOfCooperations.next_page_url" :href="fieldOfCooperations.next_page_url" class="px-3 py-1 border-t border-b border-r rounded-r-md bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Next
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="showModal" @close="closeModal">
            <template #title>
                {{ selectedFieldOfCooperation ? 'Edit Field of Cooperation' : 'Create Field of Cooperation' }}
            </template>
            <template #body>
                <Form :field-of-cooperation="selectedFieldOfCooperation" @close="closeModal" />
            </template>
        </Modal>
        <ConfirmDeleteModal :show="showDeleteModal" @close="closeDeleteModal" @confirm="deleteItem" />
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/Modal.vue';
import Form from './Form.vue';
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue';

const props = defineProps({
    fieldOfCooperations: Object,
});

const search = ref('');
const showModal = ref(false);
const selectedFieldOfCooperation = ref(null);
const showDeleteModal = ref(false);
const deleteId = ref(null);

function openModal(item = null) {
    selectedFieldOfCooperation.value = item;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    selectedFieldOfCooperation.value = null;
}

function searchItems() {
    router.get(route('field-of-cooperation.index', { search: search.value }), {}, { preserveState: true, replace: true });
}

function confirmDelete(id) {
    deleteId.value = id;
    showDeleteModal.value = true;
}

function closeDeleteModal() {
    showDeleteModal.value = false;
    deleteId.value = null;
}

function deleteItem() {
    if (deleteId.value) {
        router.delete(route('field-of-cooperation.destroy', deleteId.value), {
            preserveScroll: true,
            onSuccess: closeDeleteModal,
        });
    }
}
</script>
