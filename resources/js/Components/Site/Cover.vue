<script setup>
defineProps({ project: Object, eager: Boolean });
</script>

<template>
    <div class="cover" :data-lang="project.language">
        <img
            v-if="project.image"
            :src="project.image"
            :alt="$t('Screenshot of :title', { title: project.title })"
            width="1280"
            height="860"
            :loading="eager ? 'eager' : 'lazy'"
            decoding="async"
        />
        <ul v-else-if="project.models.length" class="map" :aria-label="$t('Data models in :title', { title: project.title })">
            <li v-for="name in project.models" :key="name">{{ name }}</li>
        </ul>
        <div v-else class="cover-title" aria-hidden="true">
            <strong>{{ project.title }}</strong>
            <span>{{ project.stack.slice(0, 3).join(", ") }}</span>
        </div>
    </div>
</template>
