<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  mode: String,
  menu: Object,
  parents: Array,
})

const form = useForm({
  key: props.menu?.key || '',
  name: props.menu?.name || '',
  route: props.menu?.route || '',
  icon: props.menu?.icon || '',
  parent_id: props.menu?.parent_id || null,
  order: props.menu?.order ?? 0,
  is_active: props.menu?.is_active ?? true,
})

function submit() {
  if (props.mode === 'create') {
    form.post(route('menus.store'))
  } else {
    form.put(route('menus.update', props.menu.id))
  }
}
</script>

<template>
  <AppLayout :title="(mode === 'create' ? 'Create' : 'Edit') + ' Menu'">
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ mode === 'create' ? 'Create Menu' : 'Edit Menu' }}</h2>
    </template>

    <div class="bg-white p-6 rounded shadow space-y-4 max-w-2xl">
      <div>
        <label class="block text-sm font-medium mb-1">Key</label>
        <input v-model="form.key" type="text" class="w-full border rounded px-3 py-2" placeholder="e.g. field-of-cooperation" />
        <div v-if="form.errors.key" class="text-sm text-rose-600 mt-1">{{ form.errors.key }}</div>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" />
        <div v-if="form.errors.name" class="text-sm text-rose-600 mt-1">{{ form.errors.name }}</div>
      </div>

      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Route name</label>
          <input v-model="form.route" type="text" class="w-full border rounded px-3 py-2" placeholder="e.g. field-of-cooperation.index" />
          <div v-if="form.errors.route" class="text-sm text-rose-600 mt-1">{{ form.errors.route }}</div>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Icon (Material Icons)</label>
          <input v-model="form.icon" type="text" class="w-full border rounded px-3 py-2" placeholder="e.g. dashboard" />
          <div v-if="form.errors.icon" class="text-sm text-rose-600 mt-1">{{ form.errors.icon }}</div>
        </div>
      </div>

      <div class="grid md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Parent</label>
          <select v-model="form.parent_id" class="w-full border rounded px-3 py-2">
            <option :value="null">None</option>
            <option v-for="p in parents" :key="p.id" :value="p.id">{{ p.name }}</option>
          </select>
          <div v-if="form.errors.parent_id" class="text-sm text-rose-600 mt-1">{{ form.errors.parent_id }}</div>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Order</label>
          <input v-model.number="form.order" type="number" min="0" class="w-full border rounded px-3 py-2" />
          <div v-if="form.errors.order" class="text-sm text-rose-600 mt-1">{{ form.errors.order }}</div>
        </div>
        <div class="flex items-center gap-2 mt-6">
          <input id="active" v-model="form.is_active" type="checkbox" class="h-4 w-4" />
          <label for="active" class="text-sm">Active</label>
        </div>
      </div>

      <div class="flex justify-end gap-3">
        <Link :href="route('menus.index')" class="px-4 py-2 rounded border">Cancel</Link>
        <button @click.prevent="submit" :disabled="form.processing" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50">
          {{ form.processing ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>
  </AppLayout>
</template>

