<script setup>
import { Link } from "@inertiajs/vue3";
import { formatDate } from "./date";

defineProps({ posts: Array });
</script>

<template>
    <article v-for="post in posts" :key="post.slug" class="entry">
        <h3><Link :href="`/blog/${post.slug}`" prefetch view-transition>{{ post.title }}</Link></h3>
        <p>{{ post.excerpt }}</p>
        <p class="stack">{{ formatDate(post.date) }}</p>
    </article>
</template>
