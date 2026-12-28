<script setup>
import { Head } from "@inertiajs/vue3";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import Layout from "@/Shared/Layout.vue";
import { dateTime } from "@/lang";

defineProps({ notifications: Array });
</script>

<template>
    <Layout>
        <Head :title="$t('Notifications')" />
        <Breadcrumb />
        <div class="bg-white shadow rounded p-6 border border-gray-300">
            <h1 class="text-xl font-bold mb-4">{{ $t("Notifications") }}</h1>
            <p v-if="!notifications.length" class="text-gray-700">{{ $t("Nothing here yet.") }}</p>
            <ul>
                <li v-for="{ id, data, created_at } in notifications" :key="id" class="mb-4 p-4 border border-gray-300 rounded">
                    <p class="font-semibold text-indigo-700">{{ data.user_name ? $t("New message from :name", { name: data.user_name }) : data.message }}</p>
                    <a v-if="data.user_email" :href="`mailto:${data.user_email}`" class="text-sm hover:underline">{{ data.user_email }}</a>
                    <p class="text-sm text-gray-600">{{ dateTime(created_at) }}</p>
                </li>
            </ul>
        </div>
    </Layout>
</template>
