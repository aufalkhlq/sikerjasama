<script setup>
import { watchEffect } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    data: Object,
})

const form = useForm({
    keterangan: '',
    file: null,
})

watchEffect(() => {
    if (!props.data) return

    const rincian = props.data?.rincian_penggunaan?.[0] || props.data?.rincian_penggunaan || null
    form.keterangan = rincian?.keterangan || ''
    form.file = null
})

function formatRupiah(val) {
    return 'Rp ' + (val ?? 0)
}

function onFileChange(event) {
    const file = event.target.files[0]
    if (!file) return
    form.file = file
}

function submit() {
    if (!form.file) return

    form.post(route('cooperation.rincian-penggunaan.store', props.data.id), {
        forceFormData: true,
        onSuccess: () => {
            form.reset('keterangan', 'file')
        },
    })
}
</script>

<template>
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl w-full max-w-3xl p-6 relative">

            <!-- CLOSE -->
            <button
                class="absolute top-4 right-4 text-gray-400 hover:text-black"
                @click="$emit('close')"
            >
                ✕
            </button>

            <h2 class="text-xl font-extrabold">
                Laporan Akhir Keuangan
            </h2>
            <p class="text-sm text-gray-500 mb-5">
                {{ data.title }}
            </p>

            <!-- DETAIL PROYEK -->
            <div class="border rounded-xl p-4 mb-4">
                <h3 class="font-semibold mb-2">Detail Proyek</h3>

                <div class="grid grid-cols-3 gap-y-2 text-sm">
                    <span class="text-gray-500">Judul Kerjasama</span>
                    <span class="col-span-2 font-medium">
                        : {{ data.title }}
                    </span>

                    <span class="text-gray-500">Rekanan</span>
                    <span class="col-span-2 font-medium">
                        : {{ data.partner }}
                    </span>
                </div>
            </div>

            <!-- RINGKASAN PENDANAAN -->
            <div class="border rounded-xl p-4 mb-4">
                <h3 class="font-semibold mb-2">Ringkasan Pendanaan</h3>

                <div class="grid grid-cols-3 gap-y-2 text-sm">
                    <span>Dana Universitas</span>
                    <span class="col-span-2">
                        : {{ formatRupiah(data.dana_univ) }}
                    </span>

                    <span>Dana Rekanan</span>
                    <span class="col-span-2">
                        : {{ formatRupiah(data.dana_partner) }}
                    </span>

                    <span class="font-semibold">Total Dana</span>
                    <span class="col-span-2 font-semibold">
                        : {{ formatRupiah(data.dana_univ + data.dana_partner) }}
                    </span>
                </div>
            </div>

            <!-- FORM RINCIAN PENGGUNAAN + CATATAN -->
            <form @submit.prevent="submit">
                <div class="mb-4">
                    <div class="flex justify-between mb-2">
                        <h3 class="font-semibold">
                            Unggah Rincian Penggunaan Dana
                        </h3>
                        <a href="#" class="text-blue-600 text-sm">
                            ⬇ Unduh Template
                        </a>
                    </div>

                    <!-- jika sudah ada file tersimpan, tampilkan link -->
                    <div
                        v-if="data.rincian_penggunaan && (data.rincian_penggunaan[0]?.file || data.rincian_penggunaan.file)"
                        class="mb-2 text-xs text-gray-600"
                    >
                        <span class="mr-1">File tersimpan:</span>
                        <a
                            :href="`/storage/${(data.rincian_penggunaan[0]?.file || data.rincian_penggunaan.file)}`"
                            target="_blank"
                            class="text-blue-600 underline"
                        >
                            Lihat Rincian Penggunaan
                        </a>
                    </div>

                    <input
                        type="file"
                        class="block w-full text-sm text-gray-500"
                        @change="onFileChange"
                    />
                </div>

                <div class="mb-6">
                    <h3 class="font-semibold mb-2">
                        Catatan Tambahan
                    </h3>
                    <textarea
                        v-model="form.keterangan"
                        class="w-full border rounded-lg p-3 text-sm"
                        placeholder="Tambahkan catatan laporan baru"
                    ></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <button
                        type="button"
                        class="px-4 py-2 rounded-lg bg-gray-100"
                        @click="$emit('close')"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-green-600 text-white flex items-center gap-2"
                        :disabled="form.processing || !form.file"
                    >
                        ➤ Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
