<template>
    <AppLayout title="Pelaporan Aktivitas Kerjasama">
        <div class="w-full">
            <section>
                <h2 class="text-2xl md:text-[20px] font-extrabold text-gray-800 mb-1">
                    Pelaporan Aktivitas Kerjasama
                </h2>
                <p class="text-sm text-gray-500 mb-4">
                    Laporkan progres pelaksanaan kerjasama yang telah disetujui.
                </p>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="min-w-full text-sm text-nowrap">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-[11px] font-semibold tracking-wide text-gray-500 uppercase">
                                    Judul Kerjasama
                                </th>
                                <th class="px-6 py-3 text-left text-[11px] font-semibold tracking-wide text-gray-500 uppercase w-40">
                                    Progres Tervalidasi
                                </th>
                                <th class="px-6 py-3 text-right text-[11px] font-semibold tracking-wide text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="item in proposals"
                                :key="item.id"
                                class="border-b last:border-b-0"
                            >
                                <td class="px-6 py-4 text-[13px] text-gray-800">
                                    {{ item.title }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="w-full flex items-center">
                                        <div class="w-40 md:w-48 bg-gray-200 rounded-full h-2 mb-1 mr-3">
                                            <div
                                                class="bg-blue-500 h-2 rounded-full transition-all"
                                                :style="{ width: `${item.progress ?? 0}%` }"
                                            />
                                        </div>
                                        <span class="text-[11px] text-gray-600 whitespace-nowrap">
                                            {{ item.progress ?? 0 }}% Tervalidasi
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button
                                        type="button"
                                        class="inline-flex items-center px-4 py-2 text-[12px] font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1"
                                        @click="openModal(item)"
                                    >
                                        <span class="mr-1">Lapor Progres</span>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="proposals.length === 0">
                                <td
                                    colspan="3"
                                    class="px-6 py-6 text-center text-sm text-gray-500"
                                >
                                    Belum ada kerjasama.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Modal Laporan Progres -->
        <TransitionRoot as="template" :show="showModal">
            <Dialog as="div" class="relative z-50" @close="closeModal">
                <TransitionChild
                    as="template"
                    enter="ease-out duration-200"
                    enter-from="opacity-0"
                    enter-to="opacity-100"
                    leave="ease-in duration-150"
                    leave-from="opacity-100"
                    leave-to="opacity-0"
                >
                    <div class="fixed inset-0 bg-black/30" />
                </TransitionChild>

                <div class="fixed inset-0 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <TransitionChild
                            as="template"
                            enter="ease-out duration-200"
                            enter-from="opacity-0 translate-y-1 scale-95"
                            enter-to="opacity-100 translate-y-0 scale-100"
                            leave="ease-in duration-150"
                            leave-from="opacity-100 translate-y-0 scale-100"
                            leave-to="opacity-0 translate-y-1 scale-95"
                        >
                            <DialogPanel class="w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-xl">
                                <div class="flex items-center justify-between px-6 py-4 border-b">
                                    <DialogTitle class="text-base font-semibold text-gray-900">
                                        Form Laporan Progres
                                    </DialogTitle>
                                    <button
                                        type="button"
                                        class="text-gray-400 hover:text-gray-600"
                                        @click="closeModal"
                                    >
                                        <span class="text-xl">&times;</span>
                                    </button>
                                </div>

                                <form class="px-6 py-4 space-y-4" @submit.prevent="submit">
                                    <div>
                                        <p class="text-[12px] text-gray-500 mb-1">Judul Kerjasama</p>
                                        <p class="text-[13px] font-semibold text-gray-800">
                                            {{ selected?.title }}
                                        </p>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            List Kegiatan yang Dilakukan
                                        </label>
                                        <textarea
                                            v-model="form.activities"
                                            rows="4"
                                            class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                            required
                                        />
                                        <InputError :message="form.errors.activities" class="mt-1" />
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Update Persentase Progres (%)
                                        </label>
                                        <input
                                            v-model.number="form.progress"
                                            type="number"
                                            min="0"
                                            max="100"
                                            placeholder="0-100"
                                            class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                            required
                                        >
                                        <InputError :message="form.errors.progress" class="mt-1" />
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Bukti Dokumentasi (PDF)
                                        </label>
                                        <input
                                            type="file"
                                            accept="application/pdf"
                                            class="text-sm"
                                            @change="onFileChange"
                                        >
                                        <p
                                            v-if="form.evidence"
                                            class="mt-1 text-[12px] text-gray-600 truncate"
                                        >
                                            {{ form.evidence.name }}
                                        </p>
                                        <InputError :message="form.errors.evidence" class="mt-1" />
                                    </div>

                                    <div class="pt-4 flex justify-end border-t mt-4">
                                        <button
                                            type="button"
                                            class="mr-3 px-4 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50"
                                            @click="closeModal"
                                        >
                                            Batal
                                        </button>
                                        <button
                                            type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md disabled:opacity-60"
                                            :disabled="form.processing"
                                        >
                                            Kirim Laporan
                                        </button>
                                    </div>
                                </form>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </Dialog>
        </TransitionRoot>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import InputError from '@/Components/InputError.vue'
import { useForm } from '@inertiajs/vue3'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { ref } from 'vue'

const props = defineProps({
    proposals: {
        type: Array,
        default: () => [],
    },
})

const showModal = ref(false)
const selected = ref(null)

const form = useForm({
    activities: '',
    progress: null,
    evidence: null,
})

function openModal(item) {
    selected.value = item

    // reset & isi dengan data terakhir jika sudah pernah submit
    form.reset()
    if (item.last_report) {
        form.activities = item.last_report.activities || ''
        form.progress = item.last_report.progress ?? null
        // file tidak bisa diprefill karena alasan keamanan browser
    }

    showModal.value = true
}

function closeModal() {
    showModal.value = false
}

function onFileChange(e) {
    const file = e.target.files[0]
    form.evidence = file || null
}

function submit() {
    if (!selected.value) return

    form.post(route('cooperation-progress.store', selected.value.id), {
        forceFormData: true,
        onSuccess: () => {
            showModal.value = false
        },
    })
}
</script>
