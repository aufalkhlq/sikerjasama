<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Link, Head, router, usePage } from '@inertiajs/vue3'
import ConfirmLogoutModal from '@/Components/ConfirmLogoutModal.vue'
import Sidebar from '@/Components/Sidebar.vue'

defineProps({ title: String })

const sidebarOpen = ref(true)
const accountDropdownOpen = ref(false)
const sidebarMenu = ref({})                // e.g. { cooperation: true }
const showConfirmLogoutModal = ref(false)

// --- optional: auto-open submenu jika URL berada di dalam group ---
const page = usePage()
onMounted(() => {
    const url = page.url
    if (url.startsWith('/field-of-cooperation') || url.startsWith('/type-of-cooperation')) {
        sidebarMenu.value.cooperation = true
    }
})

function toggleSidebar() { sidebarOpen.value = !sidebarOpen.value }
function toggleAccountDropdown() { accountDropdownOpen.value = !accountDropdownOpen.value }
function toggleSidebarMenu(menu) { sidebarMenu.value[menu] = !sidebarMenu.value[menu] }

function handleResize() { sidebarOpen.value = window.innerWidth >= 768 }
onMounted(() => { handleResize(); window.addEventListener('resize', handleResize) })
onUnmounted(() => window.removeEventListener('resize', handleResize))

const logout = () => { showConfirmLogoutModal.value = true }
const confirmLogout = () => { router.post(route('logout')); showConfirmLogoutModal.value = false }
</script>

<template>
    <div class="font-sans antialiased bg-gray-50 text-gray-800">
        <Head :title="title" />
        <div class="flex min-h-screen">
            <!-- Sidebar component -->
            <Sidebar
                :open="sidebarOpen"
                :menu-state="sidebarMenu"
                :user="$page.props.auth.user"
                @toggle-menu="toggleSidebarMenu"
            />

            <!-- Main Content Wrapper -->
            <div class="flex-1 w-full flex flex-col transition-all duration-300" :class="{ 'md:ml-64': sidebarOpen }">
                <!-- Top Navbar -->
                <nav class="bg-white h-16 flex items-center justify-between px-6 z-20 shadow-sm border-b-4 border-blue-600">
                    <div class="flex gap-6">
                        <button @click="toggleSidebar" class="text-gray-600 focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-12 6h12" />
                            </svg>
                        </button>
                        <span class="text-[24px] font-bold"><slot name="title">Pengguna Internal Sistem</slot></span>
                    </div>
                    <div class="flex items-center ml-auto">
                        <!-- User Dropdown -->
                        <div class="relative">
                            <button @click="toggleAccountDropdown" class="flex items-center space-x-2 focus:outline-none">
                                <span class="material-icons text-gray-600">account_circle</span>
                                <span class="hidden md:inline text-gray-700">{{ $page.props.auth.user.name }}</span>
                                <svg class="w-4 h-4 ml-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div v-show="accountDropdownOpen" @click.away="accountDropdownOpen = false" class="absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg z-50">
                                <Link :href="route('profile.show')" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</Link>
                                <div class="border-t border-gray-100"></div>
                                <form @submit.prevent="logout">
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <main class="flex-1 bg-gray-50">
                    <!-- Content Header -->
                    <div v-if="$slots.header" class="bg-white shadow-sm p-4 border-b">
                        <div class="flex justify-between items-center">
                            <slot name="header" />
                            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                                <li><a href="/" class="hover:text-blue-600">Home</a></li>
                                <li><span class="material-icons text-xs">chevron_right</span></li>
                                <li><span>{{ title }}</span></li>
                            </ol>
                        </div>
                    </div>

                    <!-- Page Content -->
                    <div class="p-6">
                        <slot />
                    </div>
                </main>

                <!-- Footer -->
                <footer class="bg-white border-t p-4 text-center text-sm text-gray-600">
                    <strong>Copyright &copy; 2025
                        <a href="#" class="text-blue-600">Your Company</a>.
                    </strong> All rights reserved.
                </footer>
            </div>
        </div>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
        <ConfirmLogoutModal :show="showConfirmLogoutModal" @close="showConfirmLogoutModal = false" @confirm="confirmLogout" />
    </div>
</template>
