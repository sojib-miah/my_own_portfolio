<template>
    <div class="skill-card">
        <div class="icon">{{ skill.icon }}</div>
        <p>{{ skill.name }}</p>
    </div>
</template>

<script setup>
defineProps({
    skill: Object,
});
</script>

<style scoped>
.skill-card {
    width: 150px;
    height: 120px;
    background: linear-gradient(145deg, #141538, #0a0b25);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: white;
    transform: skewX(-6deg);
    transition: all 0.3s ease;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
}

.skill-card:hover {
    transform: skewX(-6deg) translateY(-8px) scale(1.05);
    box-shadow: 0 20px 60px rgba(139, 92, 246, 0.35);
    cursor: pointer;
}

.icon {
    font-size: 34px;
}

.skill-card p {
    font-size: 15px;
    font-weight: 500;
}
</style>
