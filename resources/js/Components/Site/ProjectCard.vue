<script setup>
import { Link } from "@inertiajs/vue3";
import Cover from "./Cover.vue";

defineProps({ project: Object });
</script>

<template>
    <article class="card">
        <Cover :project="project" />
        <h3><Link :href="`/work/${project.slug}`" prefetch>{{ project.title }}</Link></h3>
        <p class="sum">{{ project.summary }}</p>
        <p class="made">{{ project.stack.join(", ") }}</p>
        <p v-if="project.live_url || project.repo_url" class="links">
            <a v-if="project.live_url" :href="project.live_url" target="_blank" rel="noopener">{{ $t("Live site") }}</a>
            <a v-if="project.repo_url" :href="project.repo_url" target="_blank" rel="noopener">{{ $t("Code") }}</a>
        </p>
    </article>
</template>
