<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import { route } from "ziggy-js";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import Layout from "@/Shared/Layout.vue";
import FileInput from "@/Shared/FileInput.vue";

const files = [
    { name: "logo", label: "Logo", accept: "image/png,image/jpeg,image/webp" },
    { name: "favaicon", label: "Favicon", accept: "image/png,image/jpeg,image/webp,.ico" },
];
const form = useForm({ logo: null, favaicon: null });

function submit() {
    form.post(route("admin.sitesetting.update"), { preserveScroll: true, onSuccess: () => form.reset() });
}
</script>

<template>
    <Head :title="$t('Site Setting')" />
    <FlashMessage v-if="$page.props.flash?.status" :message="$page.props.flash.status" type="success" />
    <Layout>
        <Breadcrumb />
        <form class="bg-white shadow rounded p-6 border border-gray-300 max-w-3xl space-y-5" @submit.prevent="submit">
            <h1 class="text-xl font-bold">{{ $t("Site Setting") }}</h1>
            <div class="grid gap-5 md:grid-cols-2">
                <div v-for="file in files" :key="file.name">
                    <FileInput v-model="form[file.name]" :label="$t(file.label)" :accept="file.accept" :multiple="false" :error="form.errors[file.name]" />
                    <img
                        v-if="$page.props.site?.[file.name]"
                        :src="`/storage/${$page.props.site[file.name]}`"
                        :alt="$t(file.label)"
                        class="w-20 h-20 mt-2 border border-slate-300 object-contain"
                    />
                </div>
            </div>
            <button class="btn rounded" :disabled="form.processing">{{ $t(form.processing ? "Saving…" : "Save") }}</button>
        </form>
    </Layout>
</template>
