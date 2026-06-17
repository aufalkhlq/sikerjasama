<template>
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl w-full max-w-3xl p-6 relative">
            <!-- Close -->
            <button
                class="absolute top-3 right-3 text-gray-400 hover:text-black"
                @click="$emit('close')"
            >
                ✕
            </button>

            <h2 class="text-xl font-extrabold">
                {{ data.title ?? data.name }}
            </h2>
            <p class="text-sm text-gray-500 mb-3">
                Rekanan: {{ data.partner ?? data.rekanan }}
            </p>

            <!-- Content -->
            <div class="border rounded-lg p-4 max-h-[420px] overflow-y-auto">
                <div
                    v-if="data.timelines && data.timelines.length"
                    class="space-y-5"
                >
                    <div
                        v-for="t in data.timelines"
                        :key="t.id"
                        class="border-l-2 pl-3"
                    >
                        <!-- Judul per timeline + status di kanan -->
                        <h3 class="font-bold text-gray-800 flex items-center justify-between gap-2">
                            <span>{{ t.judul }}</span>

                            <!-- select status per timeline -->
                            <select
                                class="border rounded px-2 py-1 text-xs"
                                v-model="timelineStatuses[t.id]"
                            >
                                <option value="progress">Progress</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </h3>
                        <p class="text-xs text-gray-500 mb-2">
                            Periode: {{ t.start_date }} - {{ t.end_date }}
                        </p>

                        <!-- History log untuk timeline ini -->
                        <div
                            v-if="t.details && t.details.length"
                            class="mb-3 space-y-2"
                        >
                            <div
                                v-for="d in t.details"
                                :key="d.id"
                                class="text-xs text-gray-700 border rounded p-2 bg-gray-50"
                            >
                                <p class="whitespace-pre-line">{{d.created_at}} - {{ d.content }}</p>
                                <div
                                    v-if="d.file"
                                    class="mt-1"
                                >
                                    <a
                                        :href="`/storage/${d.file}`"
                                        target="_blank"
                                        class="text-blue-600 underline"
                                    >
                                        Lihat File
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Form tambah log untuk timeline ini saja -->
                        <form
                            v-if="!timelineLocked[t.id]"
                            class="mt-2 space-y-2"
                            @submit.prevent="submitLog(t)"
                        >
                            <textarea
                                v-model="forms[t.id].content"
                                class="w-full border rounded-lg p-3 text-sm"
                                placeholder="Tambahkan catatan laporan untuk kegiatan ini"
                            ></textarea>

                            <div class="flex justify-between items-center">
                                <input
                                    type="file"
                                    class="text-xs"
                                    @change="onFileChange($event, t)"
                                >

                                <button
                                    type="submit"
                                    class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs"
                                    :disabled="forms[t.id].processing"
                                >
                                    Simpan Log
                                </button>
                            </div>
                        </form>

                        <div
                            v-else
                            class="mt-2 text-xs text-green-600 font-semibold"
                        >
                            Timeline ini sudah berstatus selesai, penambahan log dinonaktifkan.
                        </div>
                    </div>
                </div>

                <div v-else class="text-sm text-gray-500">
                    Belum ada timeline untuk kerjasama ini.
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    data: Object,
})

// form state per timeline id
const forms = reactive({})
// status yang sedang dipilih user / dari backend
const timelineStatuses = reactive({})
// penanda apakah timeline sudah benar-benar dikunci (selesai & tersimpan)
const timelineLocked = reactive({})

watch(
    () => props.data,
    (val) => {
        if (!val || !val.timelines) return
        val.timelines.forEach(t => {
            if (!forms[t.id]) {
                forms[t.id] = useForm({
                    content: '',
                    file: null,
                })
            }

            if (!timelineStatuses[t.id]) {
                timelineStatuses[t.id] = t.status || 'progress'
            }

            // kalau dari backend status sudah selesai, kunci form sejak awal
            if (timelineLocked[t.id] === undefined) {
                timelineLocked[t.id] = t.status === 'selesai'
            }
        })
    },
    { immediate: true }
)

function onFileChange(event, timeline) {
    const file = event.target.files[0]
    if (!file) return
    forms[timeline.id].file = file
}

function submitLog(timeline) {
    const currentStatus = timelineStatuses[timeline.id]
    const form = forms[timeline.id]

    form.transform(data => ({
        ...data,
        status: currentStatus,
    })).post(route('cooperation.timelines.logs.store', timeline.id), {
        forceFormData: true,
        onSuccess: () => {
            form.reset('content', 'file')

            // setelah berhasil simpan, jika status yang dipilih adalah 'selesai',
            // kunci timeline ini sehingga form hilang
            if (currentStatus === 'selesai') {
                timelineLocked[timeline.id] = true
            }
        },
    })
}
</script>
