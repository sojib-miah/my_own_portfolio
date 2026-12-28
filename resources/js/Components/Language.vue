<script setup>
import { locale } from "@/lang";

const other = locale === "bn" ? { code: "en", name: "English" } : { code: "bn", name: "বাংলা" };
</script>

<template>
    <!-- A full page load, because every text on the page changes. -->
    <a :href="`/lang/${other.code}`" :lang="other.code" class="px-3 py-1 border rounded">{{ other.name }}</a>
</template>
