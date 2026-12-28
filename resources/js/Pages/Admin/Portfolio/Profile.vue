<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import { route } from "ziggy-js";
import Layout from "@/Shared/Layout.vue";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import FileInput from "@/Shared/FileInput.vue";

const props = defineProps({ profile: Object });

const fields = [
    ["name", "Name"],
    ["job_title", "Job title"],
    ["headline", "Headline (the big text on the home page)"],
    ["intro", "Introduction", true],
    ["about", "About", true],
    ["location", "Location"],
    ["email", "Email"],
    ["phone", "Phone"],
    ["github", "GitHub link"],
    ["linkedin", "LinkedIn link"],
    ["facebook", "Facebook link"],
];

// The same texts in Bangla. Saved with a bn_ prefix.
const bangla = ["name", "job_title", "headline", "intro", "about", "location"];
const groups = [
    { fields },
    { bangla: true, fields: fields.filter(([name]) => bangla.includes(name)).map(([name, label, long]) => [`bn_${name}`, label, long]) },
];

const form = useForm({
    ...Object.fromEntries(fields.map(([name]) => [name, props.profile?.[name] ?? ""])),
    ...Object.fromEntries(bangla.map((name) => [`bn_${name}`, props.profile?.bn?.[name] ?? ""])),
    photo: null,
    resume: null,
});

function save() {
    form.post(route("portfolio.profile.update"), {
        preserveScroll: true,
        onSuccess: () => form.reset("photo", "resume"),
    });
}
</script>

<template>
    <Head :title="$t('Profile')" />
    <FlashMessage v-if="$page.props.flash?.status" :message="$page.props.flash.status" />
    <Layout>
        <Breadcrumb />
        <form class="bg-white shadow rounded p-6 border border-gray-300 max-w-3xl space-y-5" @submit.prevent="save">
            <h1 class="text-xl font-bold">{{ $t("Profile") }}</h1>
            <component
                :is="group.bangla ? 'details' : 'div'"
                v-for="group in groups"
                :key="String(group.bangla)"
                class="space-y-5"
                :class="{ 'border border-gray-300 rounded p-4': group.bangla }"
                :open="group.fields.some(([name]) => form.errors[name])"
            >
                <summary v-if="group.bangla" class="cursor-pointer font-semibold">{{ $t("Bangla texts (empty ones show in English)") }}</summary>
                <div v-for="[name, label, long] in group.fields" :key="name">
                    <label class="form-label" :for="name">{{ $t(label) }}</label>
                    <textarea v-if="long" :id="name" v-model="form[name]" rows="5" class="form-textarea border-gray-400 leading-normal!" />
                    <input v-else :id="name" v-model="form[name]" class="form-input border-gray-400" />
                    <p v-if="form.errors[name]" class="form-error">{{ form.errors[name] }}</p>
                </div>
            </component>
            <FileInput v-model="form.photo" :label="$t('New photo (a cut-out with a transparent background looks best)')" accept="image/*" :error="form.errors.photo" />
            <FileInput v-model="form.resume" :label="$t('New CV (PDF)')" accept="application/pdf" :error="form.errors.resume" />
            <button class="btn rounded" :disabled="form.processing">{{ $t(form.processing ? "Saving…" : "Save") }}</button>
        </form>
    </Layout>
</template>
