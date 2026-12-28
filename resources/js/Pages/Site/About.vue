<script>
import SiteLayout from "@/Components/Site/SiteLayout.vue";
export default { layout: SiteLayout };
</script>

<script setup>
import { computed } from "vue";
import { Head } from "@inertiajs/vue3";
import SkillRows from "@/Components/Site/SkillRows.vue";

const props = defineProps({ profile: Object, experiences: Array, skills: Array });

const groups = computed(() =>
    [["work", "Experience"], ["education", "Education"]]
        .map(([type, title]) => ({ title, items: props.experiences.filter((item) => item.type === type) }))
        .filter(({ items }) => items.length),
);
</script>

<template>
    <Head :title="`${$t('About')} | ${profile?.name}`" />
    <div v-if="profile" class="page wrap">
        <section class="person">
            <figure><img :src="`/images/sojib-thinking.webp`" width="447" height="541" :alt="profile.name" /></figure>
            <div>
                <h1>{{ $t("About me") }}</h1>
                <p class="about">{{ profile.about }}</p>
                <div class="actions"><a class="button" :href="profile.resume" download>{{ $t("Download CV") }}</a></div>
            </div>
        </section>
        <section v-for="{ title, items } in groups" :key="title" class="sub">
            <h2>{{ $t(title) }}</h2>
            <article v-for="item in items" :key="item.id" class="job" data-lang="Vue">
                <p class="when">{{ item.period }}</p>
                <div>
                    <h3>{{ item.title }}</h3>
                    <p>{{ item.organisation }}</p>
                    <ul v-if="item.points.length" class="what"><li v-for="point in item.points" :key="point">{{ point }}</li></ul>
                </div>
            </article>
        </section>
        <section v-if="skills.length" class="sub">
            <h2>{{ $t("What I work with") }}</h2>
            <SkillRows :skills="skills" />
        </section>
    </div>
</template>
