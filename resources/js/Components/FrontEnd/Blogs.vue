<template>
    <section
        id="blogs"
        class="relative py-32 bg-[radial-gradient(circle_at_top,_#15164a_0%,_#090a1f_45%,_#050510_100%)]"
    >
        <div class="text-center mb-24">
            <span
                class="inline-block px-6 py-2 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-lg shadow-lg"
            >
                Blogs
            </span>
        </div>

        <div
            class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 lg:grid-cols-3 gap-8"
        >
            <BlogCard v-for="(blog, i) in blogs" :key="i" :blog="blog" />
        </div>
        <div class="text-center mt-10">
            <Link
                :href="route('all.blogs')"
                class="px-7 py-3 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white shadow-lg hover:opacity-90 transition"
            >
                View Blogs
            </Link>
        </div>
    </section>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
import BlogCard from "./BlogCard.vue";
import { route } from "ziggy-js";

const blogs = [
    {
        title: "Asynchronous programming in Javascript",
        read: "3 Min Read",
        time: "2 years ago",
        likes: 9,
        comments: 0,
        description:
            "JavaScript, being a single-threaded language, can only process one task at a time...",
    },
    {
        title: "Top 20 React.JS interview questions.",
        read: "8 Min Read",
        time: "2 years ago",
        likes: 122,
        comments: 6,
        description:
            "As a React developer, it is important to have a solid understanding of the framework...",
    },
    {
        title: "How to create a Popover using React and Tailwind CSS",
        read: "2 Min Read",
        time: "1 years ago",
        likes: 23,
        comments: 3,
        description:
            "Popover is a common UI element in web applications, providing a way to display...",
    },
    {
        title: "JavaScript Closures Explained",
        read: "5 Min Read",
        time: "1 years ago",
        likes: 17,
        comments: 1,
        description:
            "Closures are one of the most powerful features in JavaScript...",
    },
    {
        title: "Understanding REST API Design",
        read: "6 Min Read",
        time: "10 months ago",
        likes: 31,
        comments: 4,
        description:
            "REST APIs allow systems to communicate over HTTP in a scalable way...",
    },
    {
        title: "Vue 3 Composition API Guide",
        read: "7 Min Read",
        time: "6 months ago",
        likes: 44,
        comments: 5,
        description:
            "Vue 3 introduces the Composition API to improve code organization...",
    },
];
</script>
