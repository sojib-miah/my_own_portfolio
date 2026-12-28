<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({ skills: Array });
</script>

<template>
    <dl>
        <div v-for="group in skills" :key="group.category" class="skill-row">
            <dt>{{ group.category }}</dt>
            <dd>
                <template v-for="{ name, label, projects } in group.skills" :key="name">
                    <Link v-if="projects" :href="`/projects?tool=${encodeURIComponent(name)}`" :aria-label="$t(':name, :count projects', { name: label, count: projects })">{{ label }}<sup>{{ $n(projects) }}</sup></Link>
                    <span v-else>{{ label }}</span>
                </template>
            </dd>
        </div>
    </dl>
</template>
