<template>
    <div class="project-card">
        <div class="card-header">
            <div class="dots">
                <span class="red"></span>
                <span class="yellow"></span>
                <span class="green"></span>
            </div>
            <div>
                <h3 class="text-center text-2xl">{{ project.title }}</h3>
            </div>
        </div>

        <div class="p-6 font-mono text-sm leading-relaxed">
            <p class="text-slate-400">
                <span class="text-pink-400">const</span> project =
                <span class="text-white">{</span>
            </p>

            <p class="ml-4 text-slate-400">
                name:
                <span class="text-emerald-400">'{{ project.title }}'</span>,
            </p>

            <p class="ml-4 text-slate-400">tools: [</p>

            <div class="ml-8 flex flex-wrap gap-2">
                <span
                    v-for="tool in project.tools"
                    :key="tool"
                    class="tool-badge"
                >
                    '{{ tool }}'
                </span>
            </div>

            <p class="ml-4 text-slate-400">],</p>

            <p class="ml-4 text-slate-400">
                role:
                <span class="text-purple-400">'{{ project.role }}'</span>,
            </p>

            <p class="ml-4 text-cyan-400">description:</p>

            <p class="ml-8 text-slate-300">'{{ project.description }}'</p>

            <p class="text-white">}</p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    project: Object,
});
</script>

<style scoped>
.project-card {
    position: sticky;
    top: 120px;
    background: linear-gradient(145deg, #141538, #0a0b25);
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
    overflow: hidden;
    transition: transform 0.4s ease;
}

.card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    color: #34f5c5;
    font-weight: 600;
}

.dots {
    display: flex;
    gap: 6px;
}

.dots span {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.red {
    background: #ff5f56;
}
.yellow {
    background: #ffbd2e;
}
.green {
    background: #27c93f;
}

.tool-badge {
    background: rgba(0, 0, 0, 0.35);
    color: #facc15;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 12px;
}
</style>
