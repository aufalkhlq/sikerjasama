<template>
    <teleport to="body">
        <div
            v-if="show"
            @click.self="$emit('close')"
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center"
        >
            <div
                class="bg-white rounded-lg shadow-xl w-full mx-auto flex flex-col max-h-[90vh]"
                :class="{
          'max-w-md': size === 'md',
          'max-w-lg': size === 'lg',
          'max-w-xl': size === 'xl',
          'max-w-2xl': size === '2xl',
          'max-w-3xl': size === '3xl',
          'max-w-4xl': size === '4xl',
          'max-w-6xl': size === '6xl',
          'max-w-full': size === 'full',
        }"
            >
                <!-- Header -->
                <div class="relative px-6 pt-6 pb-2 border-b">
                    <slot name="title" />
                    <button
                        @click="$emit('close')"
                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600"
                    >
                        <span class="material-icons">close</span>
                    </button>
                </div>

                <!-- Scrollable body -->
                <div class="flex-1 overflow-y-auto px-6 py-4">
                    <slot name="body" />
                </div>

                <!-- Footer tetap fixed di bawah -->
                <div class="border-t px-6 py-4 flex justify-end bg-white">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </teleport>
</template>

<script setup>
import { onMounted, onUnmounted } from "vue";

defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    size: {
        type: String,
        default: "md",
    },
});

const emit = defineEmits(["close"]);

const closeOnEscape = (e) => {
    if (e.key === "Escape") emit("close");
};

onMounted(() => document.addEventListener("keydown", closeOnEscape));
onUnmounted(() => document.removeEventListener("keydown", closeOnEscape));
</script>
