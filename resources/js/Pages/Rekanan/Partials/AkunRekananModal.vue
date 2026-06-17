<template>
    <Modal :show="show" @close="emit('close')" size="3xl">
        <template #title>
            <div class="text-center">
                <h3 class="font-bold text-[26px]">Formulir Pengajuan Rekanan Baru</h3>
                <p>Lengkapi data di bawah ini untuk menjadi rekanan kami</p>
            </div>
        </template>

        <template #body>
            <div class="max-w-5xl mx-auto p-6">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex-1 flex items-center gap-2">
                        <div :class="circleClass(step >= 1)">1</div>
                        <div class="h-1 flex-1" :class="step >= 2 ? 'bg-blue-600' : 'bg-gray-200'"></div>
                        <div :class="circleClass(step >= 2)">2</div>
                        <div class="h-1 flex-1" :class="step >= 3 ? 'bg-blue-600' : 'bg-gray-200'"></div>
                        <div :class="circleClass(step >= 3)">3</div>
                    </div>
                </div>

                <!-- STEP 1 -->
                <section v-if="step === 1" class="space-y-6">
                    <h2 class="text-2xl font-semibold">Langkah 1: Informasi Akun &amp; Perusahaan</h2>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Institusi/Perusahaan</label>
                        <input v-model.trim="form.name" type="text" placeholder="Teks"
                               class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                    </div>

                    <div class="rounded-lg bg-gray-50 border border-gray-200">
                        <div class="px-4 pt-4 pb-2">
                            <p class="font-semibold">Data PIC 1</p>
                        </div>
                        <div class="px-4 pb-4 grid grid-cols-1 md:grid-cols-2 gap-4 border-l-4 border-blue-600">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap PIC</label>
                                <input v-model.trim="form.pic[0].name" type="text" placeholder="Teks"
                                       class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat Email (Username)</label>
                                <input v-model.trim="form.pic[0].email" type="email" placeholder="Teks"
                                       class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password</label>
                                <input v-model="form.pic[0].password" type="password" placeholder="**************"
                                       class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 bg-blue-50" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor WA</label>
                                <input
                                    v-model.trim="form.pic[0].wa"
                                    type="text"
                                    inputmode="numeric"
                                    @input="form.pic[0].wa = form.pic[0].wa.replace(/\D/g, '')"
                                    placeholder="081263152"
                                    class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                />
                            </div>
                        </div>

                        <!-- PIC tambahan -->
                        <template v-for="(p, idx) in form.pic.slice(1)" :key="'pic-'+(idx+1)">
                            <div class="px-4 pt-4 pb-2 flex items-center justify-between mb-2">
                                <p class="font-semibold">Data PIC {{ idx + 2 }}</p>
                                <button type="button" @click="removePic(idx + 1)" class="text-red-600 hover:underline">Hapus</button>
                            </div>
                            <div class="px-4 pb-4 grid grid-cols-1 md:grid-cols-2 gap-4 border-l-4 border-blue-600">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap PIC</label>
                                    <input v-model.trim="form.pic[idx + 1].name" type="text" placeholder="Teks"
                                           class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Alamat Email (Username)</label>
                                    <input v-model.trim="form.pic[idx + 1].email" type="email" placeholder="Teks"
                                           class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Password</label>
                                    <input v-model="form.pic[idx + 1].password" type="password" placeholder="**************"
                                           class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nomor WA</label>
                                    <input v-model.trim="form.pic[idx + 1].wa" type="text"
                                           inputmode="numeric"
                                           @input="form.pic[idx + 1].wa = form.pic[idx + 1].wa.replace(/\D/g, '')"
                                           placeholder="081263152"
                                           class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                                </div>
                            </div>
                        </template>

                        <div class="bg-green-50 text-green-800 flex items-center justify-center py-3 rounded-b-lg">
                            <button type="button" class="inline-flex items-center gap-2 hover:underline" @click="addPic">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border border-green-600">+</span>
                                Tambah PIC Lain
                            </button>
                        </div>
                    </div>
                </section>

                <!-- STEP 2 -->
                <section v-else-if="step === 2" class="space-y-6">
                    <h2 class="text-2xl font-semibold">Langkah 2: Data Legalitas</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nomor NPWP</label>
                            <input v-model.trim="form.npwp" type="text"
                                   inputmode="numeric"
                                   @input="form.npwp = form.npwp.replace(/\D/g, '')"
                                   placeholder="081263152"
                                   class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nomor Induk Berusaha (NIB)</label>
                            <input v-model.trim="form.nib" type="text" placeholder="Numeric"
                                   class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alamat Sesuai Legalitas</label>
                        <textarea v-model.trim="form.address" rows="3" placeholder="Alamat resmi"
                                  class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                </section>

                <!-- STEP 3 -->
                <section v-else class="space-y-6">
                    <h2 class="text-2xl font-semibold">Langkah 3: Unggah Dokumen Legalitas</h2>
                    <p class="text-gray-600">Unggah file dalam format PDF, JPG, atau PNG. Ukuran maksimal 5MB.</p>

                    <div class="space-y-4">
                        <label class="w-full border-2 border-dashed border-gray-300 rounded-lg py-8 px-4 flex flex-col items-center text-center">
                            <span class="mb-2 font-medium">Scan NPWP</span>
                            <input type="file" class="hidden" @change="onFile($event, 'npwp')" />
                            <span class="inline-flex items-center px-4 py-2 rounded bg-gray-100 text-gray-800">Pilih File</span>
                            <span class="mt-2 text-sm text-gray-500 truncate max-w-full">{{ fileLabel('npwp') }}</span>
                        </label>

                        <label class="w-full border-2 border-dashed border-gray-300 rounded-lg py-8 px-4 flex flex-col items-center text-center">
                            <span class="mb-2 font-medium">Scan NIB</span>
                            <input type="file" class="hidden" @change="onFile($event, 'nib')" />
                            <span class="inline-flex items-center px-4 py-2 rounded bg-gray-100 text-gray-800">Pilih File</span>
                            <span class="mt-2 text-sm text-gray-500 truncate max-w-full">{{ fileLabel('nib') }}</span>
                        </label>

                        <label class="w-full border-2 border-dashed border-gray-300 rounded-lg py-8 px-4 flex flex-col items-center text-center">
                            <span class="mb-2 font-medium">Akta Pendirian Perusahaan</span>
                            <input type="file" class="hidden" @change="onFile($event, 'akta')" />
                            <span class="inline-flex items-center px-4 py-2 rounded bg-gray-100 text-gray-800">Pilih File</span>
                            <span class="mt-2 text-sm text-gray-500 truncate max-w-full">{{ fileLabel('akta') }}</span>
                        </label>
                    </div>
                </section>
            </div>
        </template>

        <template #footer>
            <div class="flex items-center justify-between w-full">
                <button v-if="step > 1" type="button" class="btn-secondary" @click="prevStep">Kembali</button>
                <span v-else></span>

                <div class="flex gap-3">
                    <danger-button @click="emit('close')">Batal</danger-button>

                    <primary-button v-if="step < 3"
                                    type="button"
                                    :disabled="(step === 1 && !canGoStep2) || (step === 2 && !canGoStep3)"
                                    @click="nextStep">Lanjutkan</primary-button>

                    <success-button v-else
                                    type="button"
                                    :disabled="!canSubmit"
                                    @click="save">Ajukan Pendaftaran</success-button>
                </div>
            </div>
        </template>
    </Modal>
</template>

<script setup>
import { ref, reactive, computed, watch, defineProps, defineEmits } from 'vue'
import { router } from '@inertiajs/vue3'
import Modal from '@/Components/Modal.vue'
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SuccessButton from "@/Components/SuccessButton.vue";
import DangerButton from "@/Components/DangerButton.vue";

const props = defineProps({
    show: { type: Boolean, default: false },
    model: { type: Object, default: null } // null = create, object = edit row
})
const emit = defineEmits(['close', 'saved'])

/** Stepper */
const step = ref(1)
const circleClass = (active) => [
    'w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold',
    active ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-700'
]

/** Form state */
const form = reactive({
    name: '',
    pic: [{ name: '', email: '', password: '', wa: '' }],
    npwp: '',
    nib: '',
    address: '',
    files: { npwp: null, nib: null, akta: null }
})

function addPic() { form.pic.push({ name: '', email: '', password: '', wa: '' }) }
function removePic(idx) { if (form.pic.length > 1) form.pic.splice(idx, 1) }
function resetAll() {
    step.value = 1
    form.name = ''
    form.pic = [{ name: '', email: '', password: '', wa: '' }]
    form.npwp = ''
    form.nib = ''
    form.address = ''
    form.files = { npwp: null, nib: null, akta: null }
}

/** Files */
function onFile(e, key) {
    const file = e.target.files?.[0] ?? null
    form.files[key] = file
}
function fileLabel(key) {
    return form.files[key]?.name || 'Belum ada file'
}

/** Validations */
const canGoStep2 = computed(() => {
    const p = form.pic[0] || {}
    return !!form.name && !!p.name && !!p.email && (!!p.password || !!props.model?.id) // saat edit, password boleh kosong
})
const canGoStep3 = computed(() => true)
const canSubmit = computed(() => !!form.files.npwp && !!form.files.nib && !!form.files.akta)

/** Prefill saat edit & reset saat modal ditutup */
watch(() => props.show, (v) => {
    if (v) {
        if (props.model) {
            // prefill edit (samakan dengan struktur datamu)
            step.value = 1
            form.name = props.model.name ?? ''
            form.pic = [{
                name: props.model.pic_name ?? '',
                email: props.model.pic_email ?? '',
                password: '', // jangan isi saat edit
                wa: props.model.pic_wa ?? ''
            }]
            form.npwp = props.model.npwp ?? ''
            form.nib  = props.model.nib ?? ''
            form.address = props.model.address ?? ''
            form.files = { npwp: null, nib: null, akta: null }
        } else {
            resetAll()
        }
    } else {
        resetAll()
    }
})

function nextStep() { if (step.value < 3) step.value++ }
function prevStep() { if (step.value > 1) step.value-- }

/** Submit */
function save() {
    const payload = {
        name: form.name,
        pic: form.pic,
        npwp: form.npwp,
        nib: form.nib,
        address: form.address
    }

    const fd = new FormData()
    Object.entries(payload).forEach(([k, v]) => {
        fd.append(k, typeof v === 'object' ? JSON.stringify(v) : v)
    })
    if (form.files.npwp) fd.append('scan_npwp', form.files.npwp)
    if (form.files.nib)  fd.append('scan_nib', form.files.nib)
    if (form.files.akta) fd.append('scan_akta', form.files.akta)

    if (props.model?.id) {
        router.post(route('akun-rekanan.update', props.model.id), fd, {
            forceFormData: true,
            onSuccess: () => emit('saved')
        })
    } else {
        router.post(route('akun-rekanan.store'), fd, {
            forceFormData: true,
            onSuccess: () => emit('saved')
        })
    }
}
</script>
