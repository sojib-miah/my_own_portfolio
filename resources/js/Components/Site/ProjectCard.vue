<script setup>
import { Link } from "@inertiajs/vue3";
import Cover from "./Cover.vue";

// A project as a book: the spine on the left carries its language and year.
defineProps({ project: Object, points: { type: Array, default: () => [] }, wide: Boolean });
</script>

<template>
    <article class="card" :class="{ wide }" :data-lang="project.language">
        <p class="card-spine">
            <span>{{ project.language }}</span>
            <span v-if="project.started_on">{{ $n(project.started_on.slice(0, 4)) }}</span>
        </p>
        <Cover :project="project" />
        <div class="card-text">
            <h3><Link :href="`/work/${project.slug}`" prefetch>{{ project.title }}</Link></h3>
            <p class="sum">{{ project.summary }}</p>
            <ul v-if="points.length" class="what"><li v-for="point in points" :key="point">{{ point }}</li></ul>
            <ul class="chips" :aria-label="$t('Built with')"><li v-for="tool in project.stack" :key="tool">{{ tool }}</li></ul>
            <p v-if="project.live_url || project.repo_url" class="card-links">
                <a v-if="project.live_url" class="live" :href="project.live_url" target="_blank" rel="noopener">{{ $t("Live site") }}</a>
                <a v-if="project.repo_url" :href="project.repo_url" target="_blank" rel="noopener">{{ $t("Code") }}</a>
            </p>
        </div>
    </article>
</template>
