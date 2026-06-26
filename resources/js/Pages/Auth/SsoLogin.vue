<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticationCard from '@/Components/AuthenticationCard.vue';
import AuthenticationCardLogo from '@/Components/AuthenticationCardLogo.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

</script>

<template>
    <Head title="Log in" />

    <AuthenticationCard>

        <div class="flex items-center justify-center h-full py-5">
            <Link :href="'/'">
                <img src="/logo.png" alt="Logo" class="h-[80px] w-[80px]" />
            </Link>
        </div>
        <div class="text-[12px] text-center py-2">Sistem Informasi Penelitian dan Pengabdian FT UNDIP</div>


        <div class="flex items-center justify-center mt-4">
            <a :href="route('sso.authenticate')" class="inline-flex items-center px-4 py-2 bg-[#2563eb] dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 transition ease-in-out duration-150">
                Log in with SSO
            </a>
        </div>

    </AuthenticationCard>
</template>

