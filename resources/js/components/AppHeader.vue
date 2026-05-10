<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <!-- Green Upper Header -->
    <header class="w-full py-1 text-white bg-[#096B04]">
        <div class="flex items-center justify-between px-5">
            <img src="/images/bsu.png" alt="Company Logo" class="logo" />

        </div>
    </header>
</template>

<style lang="css" scoped>
    .logo {
        width: 80px;
    }
</style>
