<script>
import SiteLayout from "@/Components/Site/SiteLayout.vue";
export default { layout: SiteLayout };
</script>

<script setup>
import { Head } from "@inertiajs/vue3";
import PostList from "@/Components/Site/PostList.vue";

defineProps({ posts: Array, profile: Object });
</script>

<template>
    <Head :title="`${$t('Writing')} | ${profile?.name}`" />
    <section class="page wrap">
        <h1>{{ $t("Writing") }}</h1>
        <div v-if="posts.length" class="posts"><PostList :posts="posts" /></div>
        <p v-else class="lead">{{ $t("No articles published yet.") }}</p>
    </section>
</template>
