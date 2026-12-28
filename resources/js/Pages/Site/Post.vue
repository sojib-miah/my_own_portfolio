<script>
import SiteLayout from "@/Components/Site/SiteLayout.vue";
export default { layout: SiteLayout };
</script>

<script setup>
import { Head } from "@inertiajs/vue3";
import { formatDate } from "@/Components/Site/date";

defineProps({ post: Object, profile: Object });
</script>

<template>
    <Head :title="`${post.title} | ${profile?.name}`" />
    <article class="page wrap">
        <h1>{{ post.title }}</h1>
        <p class="lead">{{ post.excerpt }}</p>
        <p class="facts">
            <span v-if="post.date">{{ formatDate(post.date) }}</span>
            <span>{{ $t(':count min read', { count: post.minutes }) }}</span>
        </p>
        <div class="prose" v-html="post.body"></div>
    </article>
</template>
