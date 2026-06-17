<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Management User
            </h2>
        </template>

        <div class="py-0">
            <div class="w-full">
                <div class="bg-white overflow-hidden shadow-xl">
                    <div>
                        <div class="flex justify-between items-center mb-4 px-6 pt-6">
                            <div class="font-bold text-[20px]">Daftar Management User</div>
                            <button
                                @click="openModal()"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                            >
                                Buat Akun Baru
                            </button>
                        </div>

                        <!-- tabel dummy -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="user in props.users.data" :key="user.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ user.name }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ user.email }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ user.system_role }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ user.status ?? 'Aktif' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-4"
                                                @click="openModal(user)">
                                            Edit
                                        </button>
                                        <button class="text-red-600 hover:text-red-900">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div
                            v-if="props.users?.links?.length"
                            class="px-6 py-4 border-t border-gray-100 flex flex-wrap gap-2 justify-end bg-white"
                        >
                            <Link
                                v-for="link in props.users.links"
                                :key="link.label"
                                :href="link.url || '#'"
                                v-html="link.label"
                                class="px-3 py-1 rounded text-sm"
                                :class="[
                            link.active
                                ? 'bg-blue-600 text-white'
                                : 'bg-white text-gray-700 border border-gray-200',
                            !link.url
                                ? 'opacity-50 cursor-default'
                                : 'hover:bg-gray-100',
                        ]"
                            />
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <Modal :show="showModal" @close="closeModal">
            <template #title>
                <div>
                    <h3 class="font-bold text-[20px]">Tambah Pengguna dari SIKEPO</h3>
                </div>
            </template>

            <template #body>
                <p>Masukkan Nomor Induk Pegawai (NIP) untuk
                    menarik data dari Sistem Kepegawaian (SIKEPO).</p>
                <div class="my-3">
                    <label for="nip" class="block font-medium text-sm text-gray-700">NIP</label>
                    <input id="nip" type="number" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </template>
            <template #footer>
                <button type="button" @click="closeModal" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Batal
                </button>

                <button type="button" class="btn-primary">
                    Tarik Data
                </button>
            </template>
        </Modal>
    </AppLayout>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue'
import {Link, router} from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
    users: Object
});

const showModal = ref(false);
const selectedId = ref(null)

function openModal(item = null) {
    selectedId.value = item;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    selectedId.value = null;
}

</script>
<style scoped>
.btn-primary { @apply bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed; }
.btn-secondary { @apply bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300; }
.btn-danger { @apply bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700; }
.btn-success { @apply bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed; }
</style>
