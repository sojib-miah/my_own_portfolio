<script setup>
import Navbar from "@/Components/FrontEnd/Navbar.vue";
import Footer from "@/Components/FrontEnd/Footer.vue";
</script>

<template>
    <Navbar />
    <main class="pt-20">
        <slot />
    </main>
    <Footer />
</template>
