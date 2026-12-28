<script setup>
import { Head, router, usePage } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import Pagination from "@/Shared/Pagination.vue";
import MessageDialog from "@/Components/MessageDialog.vue";
import { ref } from "vue";
import { route } from "ziggy-js";
import { dateTime, t } from "@/lang";

const page = usePage();
const props = defineProps({
    avatar: String,
    auth: Object,
    contacts: Object,
});
const auth = props.auth || page.props.auth || {};

const open = ref(null);

function setRead(contact, read) {
    router.put(route("admin.contact.read", contact.id), { read }, {
        only: ["auth", "contacts"],
        async: true,
        preserveScroll: true,
        preserveState: true,
        showProgress: false,
    });
}
function view(contact) {
    open.value = contact;
    if (!contact.read_at) setRead(contact, true);
}
function markUnread(contact) {
    open.value = null;
    setRead(contact, false);
}

function remove(contact) {
    if (confirm(t("Delete this contact?"))) {
        router.delete(route("admin.contact.destroy", contact.id));
    }
}
</script>

<template>
    <Head :title="$t('Admin Dashboard')" />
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
                    {{ $t("Welcome") }} {{ auth.user?.name }}
                    <!-- <img :src="$page.props.auth.avatar" alt="Avatar" /> -->
                </h1>
                <div
                    class="bg-white shadow rounded p-3 sm:p-6 h-fit border border-gray-300"
                >
                    <div class="flex justify-between">
                        <h2 class="text-lg font-semibold mb-4 w-1/2">
                            <i class="fa-solid fa-list"></i> {{ $t("All Messages") }}
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                    <table
                        class="min-w-full table-auto border border-gray-400 bg-white rounded shadow"
                    >
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left">#</th>
                                <th class="px-3 py-2 text-left">{{ $t("Name") }}</th>
                                <th class="px-3 py-2 text-left">{{ $t("Message") }}</th>
                                <th class="px-3 py-2 text-left">{{ $t("Status") }}</th>
                                <th class="px-3 py-2 text-left sticky right-0 bg-gray-100">{{ $t("Actions") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(contact, i) in contacts.data"
                                :key="contact.id"
                                class="border-t border-gray-400 text-gray-800"
                                :class="contact.read_at ? 'bg-white' : 'bg-indigo-50 font-semibold'"
                            >
                                <td class="px-3 py-2">{{ $n(contacts.from + i) }}</td>
                                <td class="px-3 py-2">
                                    {{ contact.name }}
                                    <span class="block text-sm font-normal text-gray-600">{{ contact.email }}</span>
                                    <span v-if="contact.phone" class="block text-sm font-normal text-gray-600">{{ contact.phone }}</span>
                                </td>
                                <td class="px-3 py-2 w-full max-w-40">
                                    <span class="block truncate">{{ contact.message }}</span>
                                    <span class="block truncate text-sm font-normal text-gray-600">{{ dateTime(contact.created_at) }}</span>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $t(contact.read_at ? "Read" : "Unread") }}</td>
                                <!-- Stays in view when the table is wider than the screen. -->
                                <td class="px-3 py-2 whitespace-nowrap sticky right-0 bg-inherit">
                                    <button type="button" class="text-blue-600 hover:underline mr-3" @click="view(contact)">
                                        <i class="fa fa-eye"></i> {{ $t("View") }}
                                    </button>
                                    <button type="button" class="text-red-600 hover:underline" :aria-label="$t('Delete')" @click="remove(contact)">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <p v-if="!contacts.data.length" class="mt-4 text-gray-700">{{ $t("Nothing here yet.") }}</p>
                    <Pagination :links="contacts.links" />
                </div>
            </div>
        </Layout>
        <MessageDialog :message="open" @close="open = null" @unread="markUnread" />
    </div>
</template>
