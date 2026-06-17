<template>
    <form @submit.prevent="submit">
        <div>
            <label for="name" class="block font-medium text-sm text-gray-700">Name</label>
            <input id="name" type="text" v-model="form.name" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <div v-if="form.errors.name" class="text-red-600 mt-2">{{ form.errors.name }}</div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="button" @click="$emit('close')" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                Cancel
            </button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700" :disabled="form.processing">
                {{ typeOfCooperation ? 'Update' : 'Create' }}
            </button>
        </div>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    typeOfCooperation: Object,
});

const emit = defineEmits(['close']);

const form = useForm({
    name: props.typeOfCooperation ? props.typeOfCooperation.name : '',
});

const submit = () => {
    if (props.typeOfCooperation) {
        form.put(route('type-of-cooperation.update', props.typeOfCooperation.id), {
            onSuccess: () => emit('close'),
        });
    } else {
        form.post(route('type-of-cooperation.store'), {
            onSuccess: () => emit('close'),
        });
    }
};
</script>

