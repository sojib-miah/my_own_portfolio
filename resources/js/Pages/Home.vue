<template>
    <Layout>
        <Head title="Portfolio Md. Sojib" />
        <Hero />
        <About />
        <Experience />
        <Skills />
        <Projects />
        <Education />
        <Blogs />
        <Contact />
    </Layout>
</template>

<script setup>
import Layout from "@/Shared/FrontEnd/Layout.vue";
import Hero from "@/Components/FrontEnd/Hero.vue";
import About from "@/Components/FrontEnd/About.vue";
import Skills from "@/Components/FrontEnd/Skills.vue";
import Experience from "@/Components/FrontEnd/Experience.vue";
import Projects from "@/Components/FrontEnd/Projects.vue";
import Contact from "@/Components/FrontEnd/Contact.vue";
import Education from "@/Components/FrontEnd/Education.vue";
import Blogs from "@/Components/FrontEnd/Blogs.vue";
import { Head } from "@inertiajs/vue3";
</script>
