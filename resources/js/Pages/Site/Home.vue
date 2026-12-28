<script>
import SiteLayout from "@/Components/Site/SiteLayout.vue";
export default { layout: SiteLayout };
</script>

<script setup>
import { computed } from "vue";
import { Head, Link } from "@inertiajs/vue3";
import Cover from "@/Components/Site/Cover.vue";
import PostList from "@/Components/Site/PostList.vue";
import ProjectCard from "@/Components/Site/ProjectCard.vue";
import Shelf from "@/Components/Site/Shelf.vue";
import SkillRows from "@/Components/Site/SkillRows.vue";

const props = defineProps({
    profile: Object,
    shelf: Array,
    featured: Array,
    live: Array,
    skills: Array,
    experiences: Array,
    posts: Array,
});
const jobs = computed(() => props.experiences.filter((item) => item.type === "work"));
</script>

<template>
    <Head :title="profile ? `${profile.name}, ${profile.job_title}` : $t('Portfolio')" />

    <template v-if="profile">
        <div class="room">
            <section class="hero wrap">
                <div class="hero-text">
                    <h1>{{ profile.name }}</h1>
                    <p class="headline">{{ profile.headline }}</p>
                    <p class="intro">{{ profile.intro }}</p>
                    <div class="actions">
                        <Link class="button" href="/projects">{{ $t("See the projects") }}</Link>
                        <a class="button plain" :href="profile.resume" download>{{ $t("Download CV") }}</a>
                    </div>
                </div>
                <img class="portrait" :src="profile.photo" width="431" height="487" :alt="$t('Portrait of :name', { name: profile.name })" />
            </section>
            <Shelf v-if="shelf.length" :books="shelf" />
        </div>

        <section v-if="featured.length" class="section wrap">
            <div class="section-head">
                <div>
                    <h2>{{ $t("The big ones") }}</h2>
                    <p>{{ $t("Full systems with their own admin panels. The coloured covers are maps: every block is one data model in the system.") }}</p>
                </div>
            </div>
            <article class="lead-project" :data-lang="featured[0].language">
                <Cover :project="featured[0]" />
                <div>
                    <h3><Link :href="`/work/${featured[0].slug}`" prefetch>{{ featured[0].title }}</Link></h3>
                    <p class="sum">{{ featured[0].summary }}</p>
                    <ul class="what"><li v-for="point in featured[0].highlights" :key="point">{{ point }}</li></ul>
                    <p class="made">{{ featured[0].stack.join(", ") }}</p>
                    <p class="links">
                        <Link :href="`/work/${featured[0].slug}`">{{ $t("Read more") }}</Link>
                        <a v-if="featured[0].repo_url" :href="featured[0].repo_url" target="_blank" rel="noopener">{{ $t("Code") }}</a>
                    </p>
                </div>
            </article>
            <div class="trio">
                <article v-for="project in featured.slice(1)" :key="project.slug" :data-lang="project.language">
                    <Cover :project="project" />
                    <h3><Link :href="`/work/${project.slug}`" prefetch>{{ project.title }}</Link></h3>
                    <p class="sum">{{ project.summary }}</p>
                    <ul class="what"><li v-for="point in project.highlights.slice(0, 3)" :key="point">{{ point }}</li></ul>
                    <p class="made">{{ project.stack.join(", ") }}</p>
                </article>
            </div>
        </section>

        <section v-if="live.length" class="band section">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <h2>{{ $t("Open one and try it") }}</h2>
                        <p>{{ $t("These are online now. Each project page can show the site at phone, tablet and desktop width.") }}</p>
                    </div>
                    <Link class="button plain" href="/projects">{{ $t('All :count projects', { count: shelf.length }) }}</Link>
                </div>
                <div class="grid"><ProjectCard v-for="project in live" :key="project.slug" :project="project" /></div>
            </div>
        </section>

        <section v-if="skills.length" id="skills" class="section wrap">
            <div class="section-head">
                <div>
                    <h2>{{ $t("What I work with") }}</h2>
                    <p>{{ $t("A number means that many projects here use it. Click one to see them.") }}</p>
                </div>
            </div>
            <SkillRows :skills="skills" />
        </section>

        <section v-if="jobs.length" class="band section">
            <div class="wrap">
                <div class="section-head">
                    <h2>{{ $t("Experience") }}</h2>
                    <Link class="button plain" href="/about">{{ $t("More about me") }}</Link>
                </div>
                <article v-for="item in jobs" :key="item.id" class="job" data-lang="Vue">
                    <p class="when">{{ item.period }}</p>
                    <div>
                        <h3>{{ item.title }}</h3>
                        <p>{{ item.organisation }}</p>
                        <ul class="what"><li v-for="point in item.points" :key="point">{{ point }}</li></ul>
                    </div>
                </article>
            </div>
        </section>

        <section v-if="posts.length" class="section wrap">
            <h2>{{ $t("Writing") }}</h2>
            <div class="posts"><PostList :posts="posts" /></div>
        </section>
    </template>

    <section v-else class="page wrap">
        <h1>{{ $t("Nothing here yet") }}</h1>
        <p class="lead">{{ $t("Add your profile in the admin panel, or run the PortfolioSeeder.") }}</p>
    </section>
</template>
