<script setup>
defineProps({ data: Object })

function rupiah(v) {
    return 'Rp ' + (Number(v) || 0).toLocaleString('id-ID')
}

function year(date) {
    return date ? new Date(date).getFullYear() : '-'
}
</script>

<template>
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl w-full max-w-3xl p-6 relative">

            <!-- CLOSE -->
            <button
                class="absolute top-4 right-4 text-gray-400 hover:text-black"
                @click="$emit('close')"
            >
                ✕
            </button>

            <!-- HEADER -->
            <h2 class="text-xl font-extrabold text-gray-800">
                {{ data.name }}
            </h2>
            <p class="text-gray-500 mb-4">
                {{ data.field_cooperation }} • {{ year(data.created_at) }}
            </p>

            <!-- INFO GRID -->
            <div class="grid grid-cols-2 gap-y-4 text-sm mb-4">
                <div>
                    <p class="text-gray-400">Rekanan</p>
                    <p class="font-medium">{{ data.partner }}</p>
                </div>

                <div>
                    <p class="text-gray-400">PIC Rekanan</p>
                    <p class="font-medium">
                        {{ data.partner_pic || '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400">Dana Rekanan</p>
                    <p class="font-medium">{{ rupiah(data.rekanan) }}</p>
                </div>

                <div>
                    <p class="text-gray-400">Dana Universitas</p>
                    <p class="font-medium">{{ rupiah(data.university) }}</p>
                </div>
            </div>

            <hr class="my-4">

            <!-- TOTAL -->
            <div class="mb-5">
                <p class="text-gray-400 text-sm">Total Dana</p>
                <p class="text-lg font-extrabold text-gray-900">
                    {{ rupiah(data.total) }}
                </p>
            </div>

            <!-- CATATAN -->
            <div v-if="data.note_keuangan" class="mb-5">
                <p class="text-gray-400 text-sm">Catatan Keuangan</p>
                <p class="text-sm text-gray-700">
                    {{ data.note_keuangan }}
                </p>
            </div>

            <!-- DOKUMEN -->
            <div class="border rounded-xl p-4 space-y-3">
                <h3 class="font-semibold">Dokumen</h3>

                <div
                    v-if="data.proposal_file"
                    class="flex items-center justify-between text-sm"
                >
                    <span>📄 Proposal</span>
                    <a
                        :href="`/storage/${data.proposal_file}`"
                        target="_blank"
                        class="text-blue-600 font-medium"
                    >
                        Unduh ⬇
                    </a>
                </div>

                <div
                    v-if="data.file_pendukung"
                    class="flex items-center justify-between text-sm"
                >
                    <span>🧾 Dokumen Pendukung</span>
                    <a
                        :href="`/storage/${data.file_pendukung}`"
                        target="_blank"
                        class="text-blue-600 font-medium"
                    >
                        Unduh ⬇
                    </a>
                </div>

                <p
                    v-if="!data.proposal_file && !data.file_pendukung"
                    class="text-sm text-gray-400"
                >
                    Tidak ada dokumen tersedia
                </p>
            </div>

            <!-- FOOTER -->
            <div class="flex justify-end mt-6">
                <button
                    class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200"
                    @click="$emit('close')"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>
