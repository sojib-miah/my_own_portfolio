<script setup>
// List and form for projects, experience, skills and posts.
// The fields come from PortfolioController::resources().
import { computed, defineAsyncComponent, onUnmounted, ref, watch } from "vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import { route } from "ziggy-js";
import Layout from "@/Shared/Layout.vue";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import FileInput from "@/Shared/FileInput.vue";
import Pagination from "@/Shared/Pagination.vue";
import SearchFilter from "@/Shared/SearchFilter.vue";
import { t } from "@/lang";

const RichTextEditor = defineAsyncComponent(() => import("@/Shared/RichTextEditor.vue"));

const props = defineProps({ resource: String, title: String, fields: Array, items: Object, search: String });

const editing = ref(null); // null: closed, {}: new item, otherwise the item
const form = useForm({});
const nameField = computed(() => props.fields.find((f) => ["title", "name"].includes(f.name)).name);

const groups = computed(() => [
    { bangla: false, fields: props.fields.filter((field) => !field.bn) },
    { bangla: true, fields: props.fields.filter((field) => field.bn) },
]);

const empty = { checkbox: false, list: "", image: null };

function edit(item) {
    editing.value = item;
    const values = {};
    for (const { name, type, options } of props.fields) {
        const value = item[name];
        if (type === "list") values[name] = (value ?? []).join("\n");
        else if (type === "image") values[name] = null;
        else values[name] = value ?? empty[type] ?? options?.[0] ?? "";
    }
    form.defaults(values);
    form.reset();
    form.clearErrors();
}
watch(() => props.resource, () => (editing.value = null));

function save() {
    form.transform((data) => {
        const out = { ...data };
        for (const { name, type } of props.fields) {
            if (type === "list") out[name] = data[name].split("\n");
            if (type === "checkbox") out[name] = data[name] ? 1 : 0;
        }
        return out;
    }).post(route("portfolio.save", { resource: props.resource, id: editing.value.id }), {
        preserveScroll: true,
        onSuccess: () => (editing.value = null),
    });
}

const keyword = ref(props.search);
let timer;
function find() {
    clearTimeout(timer);
    timer = setTimeout(() => {
        const query = keyword.value.trim() ? { search: keyword.value.trim() } : {};
        router.get(route("portfolio.index", props.resource), query, { preserveState: true, preserveScroll: true, replace: true });
    }, 300);
}
onUnmounted(() => clearTimeout(timer));

const syncing = ref(false);
function syncGitHub() {
    router.post(route("portfolio.github"), {}, {
        preserveScroll: true,
        onStart: () => (syncing.value = true),
        onFinish: () => (syncing.value = false),
    });
}

function remove(item) {
    if (confirm(t("Delete “:name”? This cannot be undone.", { name: item[nameField.value] }))) {
        router.delete(route("portfolio.destroy", { resource: props.resource, id: item.id }), { preserveScroll: true });
    }
}
</script>

<template>
    <Head :title="$t(title)" />
    <FlashMessage v-if="$page.props.flash?.status" :key="$page.props.flash.status + items.total" :message="$page.props.flash.status" />
    <Layout>
        <Breadcrumb />

        <form v-if="editing" class="bg-white shadow rounded p-3 sm:p-6 border border-gray-300 max-w-3xl space-y-5" @submit.prevent="save">
            <h1 class="text-xl font-bold">{{ $t(editing.id ? "Edit" : "Add new") }}</h1>

            <component
                :is="group.bangla ? 'details' : 'div'"
                v-for="group in groups"
                :key="String(group.bangla)"
                class="space-y-5"
                :class="{ 'border border-gray-300 rounded p-4': group.bangla }"
                :open="group.fields.some(({ name }) => form.errors[name])"
            >
                <summary v-if="group.bangla" class="cursor-pointer font-semibold">{{ $t("Bangla texts (empty ones show in English)") }}</summary>
                <div v-for="field in group.fields" :key="field.name">
                    <label v-if="field.type === 'checkbox'" class="flex items-center gap-2 text-gray-700">
                        <input v-model="form[field.name]" type="checkbox" /> {{ $t(field.label) }}
                    </label>
                    <template v-else>
                        <label class="form-label" :for="field.name">{{ $t(field.label) }}</label>
                        <textarea
                            v-if="field.type === 'textarea' || field.type === 'list'"
                            :id="field.name"
                            v-model="form[field.name]"
                            rows="4"
                            class="form-textarea border-gray-400 leading-normal!"
                        />
                        <select v-else-if="field.type === 'select'" :id="field.name" v-model="form[field.name]" class="form-select border-gray-400">
                            <option v-for="option in field.options" :key="option" :value="option">{{ $t(option) }}</option>
                        </select>
                        <RichTextEditor v-else-if="field.type === 'richtext'" v-model="form[field.name]" />
                        <template v-else-if="field.type === 'image'">
                            <img v-if="editing[field.name]" :src="editing[field.name].startsWith('/') ? editing[field.name] : `/storage/${editing[field.name]}`" alt="" class="h-24 mb-2 rounded" />
                            <FileInput v-model="form[field.name]" accept="image/*" />
                        </template>
                        <input v-else :id="field.name" v-model="form[field.name]" :type="field.type" class="form-input border-gray-400" />
                    </template>
                    <p v-if="form.errors[field.name]" class="form-error">{{ form.errors[field.name] }}</p>
                </div>
            </component>

            <div class="flex gap-3">
                <button class="btn rounded" :disabled="form.processing">{{ $t(form.processing ? "Saving…" : "Save") }}</button>
                <button type="button" class="border rounded px-3" @click="editing = null">{{ $t("Cancel") }}</button>
            </div>
        </form>

        <div v-else class="bg-white shadow rounded p-3 sm:p-6 border border-gray-300">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                <h1 class="text-xl font-bold">{{ $t(title) }}</h1>
                <div class="flex gap-3">
                    <button v-if="resource === 'projects'" type="button" class="border rounded px-3" :disabled="syncing" @click="syncGitHub">
                        {{ $t(syncing ? "Reading GitHub…" : "Get repos from GitHub") }}
                    </button>
                    <button type="button" class="btn rounded" @click="edit({})">{{ $t("Add new") }}</button>
                </div>
            </div>
            <SearchFilter v-model="keyword" :placeholder="$t('Search…')" class="mb-4" @search="find" @reset="keyword = ''" />
            <p v-if="!items.data.length" class="text-gray-700">{{ search ? $t("Nothing matches “:query”.", { query: search }) : $t("Nothing here yet.") }}</p>
            <div v-else class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">{{ $t("Name") }}</th>
                        <th class="px-4 py-3 text-left">{{ $t("On site") }}</th>
                        <th class="px-4 py-3 text-left">{{ $t("Actions") }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in items.data" :key="item.id">
                        <td class="px-4 py-3">
                            {{ item[nameField] }}
                            <span v-if="item.category || item.organisation" class="text-gray-500">({{ $t(item.category || item.organisation) }})</span>
                        </td>
                        <td class="px-4 py-3">{{ $t(item.is_published ? "Shown" : "Draft") }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button type="button" class="text-indigo-600 hover:underline mr-4" @click="edit(item)">{{ $t("Edit") }}</button>
                            <button type="button" class="text-red-600 hover:underline" @click="remove(item)">{{ $t("Delete") }}</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
            <div v-if="items.data.length" class="flex flex-wrap items-center justify-between gap-3">
                <p class="mt-4 text-sm text-gray-600">{{ $t('Showing :from to :to of :total', { from: items.from, to: items.to, total: items.total }) }}</p>
                <Pagination :links="items.links" />
            </div>
        </div>
    </Layout>
</template>
