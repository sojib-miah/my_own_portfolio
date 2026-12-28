<script>
import SiteLayout from "@/Components/Site/SiteLayout.vue";
export default { layout: SiteLayout };
</script>

<script setup>
import { computed } from "vue";
import { Head, Link } from "@inertiajs/vue3";
import Cover from "@/Components/Site/Cover.vue";
import LiveDemo from "@/Components/Site/LiveDemo.vue";
import ProjectCard from "@/Components/Site/ProjectCard.vue";
import { formatDate } from "@/Components/Site/date";

const props = defineProps({ project: Object, previous: Object, next: Object, related: Array, profile: Object });

const size = computed(() => {
    const kb = props.project.size_kb;
    return kb >= 1024 ? `${(kb / 1024).toFixed(1)} MB` : kb ? `${kb} KB` : "";
});
</script>

<template>
    <Head :title="`${project.title} | ${profile?.name}`" />
    <article class="page wrap" :data-lang="project.language">
        <Link class="back" href="/projects">{{ $t("All projects") }}</Link>
        <h1>{{ project.title }}</h1>
        <p class="lead">{{ project.summary }}</p>
        <div v-if="project.live_url || project.repo_url" class="actions">
            <a v-if="project.live_url" class="button" :href="project.live_url" target="_blank" rel="noopener">{{ $t("Open live site") }}</a>
            <a v-if="project.repo_url" class="button" :class="{ plain: project.live_url }" :href="project.repo_url" target="_blank" rel="noopener">{{ $t("View code on GitHub") }}</a>
        </div>

        <div class="sheet">
            <Cover :project="project" eager />
            <div>
                <dl>
                    <div v-if="project.role"><dt>{{ $t("Role") }}</dt><dd>{{ project.role }}</dd></div>
                    <div><dt>{{ $t("Type") }}</dt><dd>{{ $t(project.category) }}</dd></div>
                    <div v-if="project.stack.length"><dt>{{ $t("Built with") }}</dt><dd>{{ project.stack.join(", ") }}</dd></div>
                    <div v-if="project.started_on"><dt>{{ $t("On GitHub") }}</dt><dd>{{ formatDate(project.started_on) }}</dd></div>
                    <div v-if="project.pushed_on"><dt>{{ $t("Last update") }}</dt><dd>{{ formatDate(project.pushed_on) }}</dd></div>
                    <div v-if="size"><dt>{{ $t("Repo size") }}</dt><dd>{{ $n(size) }}</dd></div>
                </dl>
                <ul v-if="project.highlights.length" class="what">
                    <li v-for="point in project.highlights" :key="point">{{ point }}</li>
                </ul>
            </div>
        </div>

        <div v-if="project.body" class="prose" v-html="project.body"></div>

        <section v-if="project.models.length" class="sub">
            <h2>{{ $t(':count data models', { count: project.models.length }) }}</h2>
            <p>{{ $t("What the system keeps track of, taken from its code.") }}</p>
            <ul class="map full cover" style="aspect-ratio: auto"><li v-for="name in project.models" :key="name">{{ name }}</li></ul>
        </section>

        <LiveDemo v-if="project.live_url" :key="project.slug" :url="project.live_url" :title="project.title" />

        <section v-if="related.length" class="sub">
            <h2>{{ $t("Built with similar tools") }}</h2>
            <div class="grid"><ProjectCard v-for="item in related" :key="item.slug" :project="item" /></div>
        </section>

        <nav v-if="previous && next" class="turn" :aria-label="$t('More projects')">
            <Link :href="`/work/${previous.slug}`">{{ $t('Previous: :title', { title: previous.title }) }}</Link>
            <Link :href="`/work/${next.slug}`">{{ $t('Next: :title', { title: next.title }) }}</Link>
        </nav>
    </article>
</template>
