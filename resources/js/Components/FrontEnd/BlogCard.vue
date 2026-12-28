<template>
    <div class="blog-card group">
        <div class="relative h-44 overflow-hidden">
            <div class="dummy-img"></div>
        </div>

        <div class="p-6 space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-emerald-400">{{ blog.time }}</span>
                <div class="flex gap-3 text-slate-400">
                    <span class="flex items-center gap-1"
                        >💚 {{ blog.likes }}</span
                    >
                    <span class="flex items-center gap-1"
                        >💬 {{ blog.comments }}</span
                    >
                </div>
            </div>

            <h3 class="text-lg font-semibold text-white leading-snug">
                {{ blog.title }}
            </h3>

            <p class="text-emerald-400 text-sm">
                {{ blog.read }}
            </p>

            <p class="text-slate-400 text-sm leading-relaxed line-clamp-3">
                {{ blog.description }}
            </p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    blog: Object,
});
</script>

<style scoped>
.blog-card {
    background: linear-gradient(145deg, #141538, #0a0b25);
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.45);
    overflow: hidden;
    transition: transform 0.35s ease, box-shadow 0.35s ease;
}

.blog-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 40px 120px rgba(99, 102, 241, 0.35);
}

.dummy-img {
    width: 100%;
    height: 100%;
    background: linear-gradient(120deg, #7c3aed, #22d3ee, #ec4899);
    background-size: 200% 200%;
    animation: gradientMove 6s ease infinite;
}

@keyframes gradientMove {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}
</style>
