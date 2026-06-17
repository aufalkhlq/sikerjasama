<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Akun Rekanan
            </h2>
        </template>

        <div class="py-0">
            <div class="w-full">
                <div class="bg-white overflow-hidden shadow-xl">
                    <div>
                        <div class="flex justify-between items-center mb-4 px-6 pt-6">
                            <div class="font-bold text-[20px]">Daftar Akun Rekanan</div>
                            <button
                                @click="openCreateModal"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                            >
                                Buat Akun Baru
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Institusi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. WA</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="a in data.data" :key="a.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ a.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ a.agency?.name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ a.email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ a.no_wa }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <StatusLabel :status="a.employment_status" />
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-4" @click="openEditPicModal(a)">Edit</button>
                                        <button class="text-red-600 hover:text-red-900" @click="openDeleteModal(a)">Delete</button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :data="data" @navigate="goToPage" />
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TERPISAH -->
        <AkunRekananModal
            :show="showModal"
            :model="selectedItem"
            @close="closeModal"
            @saved="onSaved"
        />

        <AkunRekananEditModal
            :show="showEditPic"
            :model="selectedForPic"
            @close="closeEditPicModal"
            @saved="onPicSaved"
        />

        <DeleteConfirmModal
            :show="showDeleteModal"
            @close="closeDeleteModal"
            @confirm="confirmDelete"
        />
    </AppLayout>
</template>

<script setup>
import { ref, defineProps } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import StatusLabel from '@/Components/StatusLabel.vue'
import AkunRekananModal from '@/Pages/Rekanan/Partials/AkunRekananModal.vue'
import AkunRekananEditModal from '@/Pages/Rekanan/Partials/AkunRekananEditPicModal.vue'
import DeleteConfirmModal from '@/Components/DeleteConfirmModal.vue'

const props = defineProps({
    data: Object,
    filters: Object
})

const showModal = ref(false)
const selectedItem = ref(null)

const showEditPic = ref(false)
const selectedForPic = ref(null)

const showDeleteModal = ref(false)
const selectedForDelete = ref(null)

function openCreateModal() {
    selectedItem.value = null
    showModal.value = true
}
function openEditModal(item) {
    selectedItem.value = item
    showModal.value = true
}
function closeModal() {
    showModal.value = false
    selectedItem.value = null
}
function onSaved() {
    // refresh data tabel setelah create/update sukses
    router.reload({ only: ['data'] })
    closeModal()
}

function openEditPicModal(row) {
    selectedForPic.value = row   // row = a (user row) dari tabel
    showEditPic.value = true
}
function closeEditPicModal() {
    showEditPic.value = false
    selectedForPic.value = null
}
function onPicSaved() {
    router.reload({ only: ['data'] })
    closeEditPicModal()
}

function openDeleteModal(item) {
    selectedForDelete.value = item
    showDeleteModal.value = true
}
function closeDeleteModal() {
    showDeleteModal.value = false
    selectedForDelete.value = null
}
function confirmDelete() {
    if (!selectedForDelete.value) return
    router.delete(route('akun-rekanan.destroy', selectedForDelete.value.id), {
        onSuccess: () => {
            closeDeleteModal()
            router.reload({ only: ['data'] })
        },
        onError: () => closeDeleteModal(),
    })
}

// contoh handler pagination (kalau Pagination-mu emit page number)
function goToPage(urlOrPage) {
    if (typeof urlOrPage === 'string') {
        router.visit(urlOrPage, { preserveScroll: true })
    } else {
        // sesuaikan kalau komponen Pagination mengirim nomor halaman
        router.get(route('akun-rekanan.index', { page: urlOrPage }), {}, { preserveScroll: true })
    }
}
</script>
