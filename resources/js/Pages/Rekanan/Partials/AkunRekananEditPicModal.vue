<template>
    <Modal :show="show" @close="emit('close')" size="xl">
        <template #title>
            <div class="text-center">
                <h3 class="font-bold text-[22px]">Edit PIC Rekanan</h3>
                <p>Perbarui data PIC rekanan. Nama institusi tidak dapat diubah.</p>
            </div>
        </template>

        <template #body>
            <div class="p-6 space-y-6">
                <!-- Nama Institusi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Institusi/Perusahaan</label>
                    <input
                        type="text"
                        :value="model?.agency?.name ?? '-'"
                        disabled
                        class="mt-1 w-full rounded border-gray-300 bg-gray-100 text-gray-700"
                    />
                </div>

                <!-- Data PIC -->
                <div class="rounded-lg bg-gray-50 border border-gray-200">
                    <div class="px-4 pt-4 pb-2">
                        <p class="font-semibold">Data PIC</p>
                    </div>
                    <div class="px-4 pb-4 grid grid-cols-1 md:grid-cols-2 gap-4 border-l-4 border-blue-600">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap PIC</label>
                            <input
                                v-model.trim="pic.name"
                                type="text"
                                placeholder="Nama PIC"
                                class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alamat Email (Username)</label>
                            <input
                                v-model.trim="pic.email"
                                type="email"
                                placeholder="email@domain.com"
                                class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password (opsional)</label>
                            <input
                                v-model="pic.password"
                                type="password"
                                placeholder="Biarkan kosong jika tidak diubah"
                                class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 bg-blue-50"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nomor WA</label>
                            <input
                                v-model.trim="pic.wa"
                                type="text"
                                inputmode="numeric"
                                @input="pic.wa = pic.wa.replace(/\D/g, '')"
                                placeholder="08xxxxxxxxxx"
                                class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template #footer>
            <div class="flex justify-between items-center w-full">
                <span></span>
                <div class="flex gap-3">
                    <secondary-button @click="emit('close')">Batal</secondary-button>
                    <success-button :disabled="!canSubmit" @click="save">Simpan Perubahan</success-button>
                </div>
            </div>
        </template>
    </Modal>
</template>

<script setup>
import { reactive, computed, watch, defineProps, defineEmits } from 'vue'
import { router } from '@inertiajs/vue3'
import Modal from '@/Components/Modal.vue'
import SecondaryButton from "@/Components/SecondaryButton.vue";
import SuccessButton from "@/Components/SuccessButton.vue";

const props = defineProps({
    show: { type: Boolean, default: false },
    model: { type: Object, default: null } // { id, name, email, no_wa, agency? }
})
const emit = defineEmits(['close', 'saved'])

const pic = reactive({ name: '', email: '', password: '', wa: '' })

watch(() => props.show, (v) => {
    if (v && props.model) {
        pic.name = props.model.name ?? ''
        pic.email = props.model.email ?? ''
        pic.password = ''
        pic.wa = props.model.no_wa ?? ''
    }
})

const canSubmit = computed(() => !!pic.name && !!pic.email)

function save() {
    const userId = props.model?.user_id ?? props.model?.id
    if (!userId) return

    const fd = new FormData()
    fd.append('name', pic.name)
    fd.append('email', pic.email)
    fd.append('no_wa', pic.wa)
    if (pic.password) fd.append('password', pic.password)
    fd.append('_method', 'PATCH') // penting: spoof PATCH agar Laravel paham

    router.post(route('akun-rekanan.update-pic', userId), fd, {
        forceFormData: true,
        onSuccess: () => emit('saved')
    })
}
</script>
