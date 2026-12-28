<script setup>
import { Head, router, usePage } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import Pagination from "@/Shared/Pagination.vue";
import { route } from "ziggy-js";

const page = usePage();
const props = defineProps({
    avatar: String,
    auth: Object,
    contacts: Object,
});
const t = (key) => page.props.translations.messages[key] ?? key;
const auth = props.auth || page.props.auth || {};

function remove(contact) {
    if (confirm("Delete this contact?")) {
        router.delete(route("admin.contact.destroy", contact.id));
    }
}
</script>

<template>
    <Head title="Admin Dashboard" />
    <FlashMessage
        v-if="$page.props.flash?.status"
        :message="$page.props.flash.status"
        type="success"
    />
    <FlashMessage
        v-if="$page.props.flash?.error"
        :message="$page.props.flash.error"
        type="error"
    />
    <FlashMessage
        v-if="$page.props.flash?.warning"
        :message="$page.props.flash.warning"
        type="warning"
    />
    <div>
        <Layout>
            <Breadcrumb />

            <div class="border border-gray-300 p-3 shadow-sm rounded">
                <h1 class="text-2xl text-black mb-2">
                    {{ t("welcome") }} {{ auth.user?.name }}
                    <!-- <img :src="$page.props.auth.avatar" alt="Avatar" /> -->
                </h1>
                <div
                    class="bg-white shadow rounded p-6 h-fit border border-gray-300"
                >
                    <div class="flex justify-between">
                        <h2 class="text-lg font-semibold mb-4 w-1/2">
                            <i class="fa-solid fa-list"></i> All Messages
                        </h2>
                    </div>
                    <table
                        class="min-w-full table-auto border border-gray-400 bg-white rounded shadow"
                    >
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">#</th>
                                <th class="px-4 py-2 text-left">Name</th>
                                <th class="px-4 py-2 text-left">Email</th>
                                <th class="px-4 py-2 text-left">Message</th>
                                <th class="px-4 py-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(contact, i) in contacts.data"
                                :key="contact.id"
                                class="border-t border-gray-400 hover:bg-gray-50"
                            >
                                <td class="px-4 py-2">{{ i + 1 }}</td>
                                <td class="px-4 py-2 font-medium text-gray-800">
                                    {{ contact.name }}
                                </td>
                                <td class="px-4 py-2 font-medium text-gray-800">
                                    {{ contact.email }}
                                </td>
                                <td class="px-4 py-2 font-medium text-gray-800">
                                    {{ contact.message }}
                                </td>
                                <td class="px-4 py-2">
                                    <button
                                        @click="remove(contact)"
                                        class="text-red-600 hover:underline"
                                    >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <Pagination :links="contacts.links" />
                </div>
            </div>
        </Layout>
    </div>
</template>
