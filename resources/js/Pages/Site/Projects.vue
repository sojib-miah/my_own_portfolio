<script>
import SiteLayout from "@/Components/Site/SiteLayout.vue";
export default { layout: SiteLayout };
</script>

<script setup>
import { computed, reactive, watch } from "vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import ProjectCard from "@/Components/Site/ProjectCard.vue";

const props = defineProps({ projects: Array, profile: Object });

// The filters live in the address, so a filtered list can be shared.
const page = usePage();
const read = () => {
    const params = new URLSearchParams(page.url.split("?")[1]);
    return { q: params.get("q") ?? "", tool: params.get("tool") ?? "", type: params.get("type") ?? "", sort: params.get("sort") ?? "" };
};
const filters = reactive(read());
const query = () => new URLSearchParams(Object.entries(filters).filter(([, value]) => value)).toString();
let timer;
watch(filters, () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        if (location.pathname !== "/projects") return;
        const search = query();
        router.replace({ url: `/projects${search ? `?${search}` : ""}`, preserveState: true, preserveScroll: true });
    }, 250);
});

const tools = computed(() => [...new Set(props.projects.flatMap((project) => project.stack))].sort((a, b) => a.localeCompare(b)));

const found = computed(() => {
    const words = filters.q.toLowerCase().split(/\s+/).filter(Boolean);
    return props.projects.filter((project) => {
        const text = [project.title, project.summary, project.language, ...project.stack, ...project.highlights].join(" ").toLowerCase();
        return (!filters.tool || project.stack.includes(filters.tool)) && words.every((word) => text.includes(word));
    });
});
const types = computed(() => {
    const counts = {};
    for (const { category } of props.projects) counts[category] = 0;
    for (const { category } of found.value) counts[category]++;
    return Object.entries(counts);
});
const shown = computed(() => {
    const list = found.value.filter((project) => !filters.type || project.category === filters.type);
    if (filters.sort === "new") return list.sort((a, b) => (b.started_on ?? "").localeCompare(a.started_on ?? ""));
    if (filters.sort === "name") return list.sort((a, b) => a.title.localeCompare(b.title));
    return list;
});
const clear = () => Object.assign(filters, { q: "", tool: "", type: "" });
</script>

<template>
    <Head :title="`${$t('Projects')} | ${profile?.name}`" />
    <section class="page wrap">
        <h1>{{ $t("Projects") }}</h1>
        <p class="lead">{{ $t("From full Laravel systems to the first pages I ever put online.") }}</p>

        <div class="tools">
            <label class="field"><span>{{ $t("Search") }}</span><input v-model="filters.q" type="search" :placeholder="$t('Try “shop” or “login”')" /></label>
            <label class="field">
                <span>{{ $t("Built with") }}</span>
                <select v-model="filters.tool">
                    <option value="">{{ $t("Anything") }}</option>
                    <option v-for="tool in tools" :key="tool">{{ tool }}</option>
                </select>
            </label>
            <label class="field">
                <span>{{ $t("Order") }}</span>
                <select v-model="filters.sort">
                    <option value="">{{ $t("Biggest work first") }}</option>
                    <option value="new">{{ $t("Newest first") }}</option>
                    <option value="name">{{ $t("By name") }}</option>
                </select>
            </label>
        </div>
        <div class="tabs" role="group" :aria-label="$t('Type of project')">
            <button type="button" :aria-pressed="!filters.type" @click="filters.type = ''">{{ $t("All") }}<small>{{ $n(found.length) }}</small></button>
            <button v-for="[name, count] in types" :key="name" type="button" :aria-pressed="filters.type === name" @click="filters.type = name">
                {{ $t(name) }}<small>{{ $n(count) }}</small>
            </button>
        </div>

        <h2 class="skip">{{ $t("All projects") }}</h2>
        <TransitionGroup v-if="shown.length" tag="div" name="grid" class="grid">
            <ProjectCard v-for="project in shown" :key="project.slug" :project="project" />
        </TransitionGroup>
        <div v-else>
            <p class="lead">{{ $t("No project matches that.") }}</p>
            <div class="actions"><button class="button" type="button" @click="clear">{{ $t("Clear the filters") }}</button></div>
        </div>
        <p class="skip" role="status">{{ $t(':count projects shown', { count: shown.length }) }}</p>
    </section>
</template>
