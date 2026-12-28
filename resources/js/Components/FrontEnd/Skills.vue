<template>
    <section
        id="skills"
        class="relative py-32 overflow-hidden bg-[radial-gradient(circle_at_top,_#15164a_0%,_#090a1f_45%,_#050510_100%)]"
    >
        <div
            class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px), linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:90px_90px] opacity-20 pointer-events-none"
        ></div>

        <div class="relative z-10 text-center mb-20">
            <span
                class="inline-block px-6 py-2 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-lg shadow-lg"
            >
                Skills
            </span>
        </div>

        <div class="relative z-10 overflow-hidden mx-auto max-w-7xl py-10">
            <div class="marquee group">
                <div class="marquee-track">
                    <SkillCard
                        v-for="(skill, i) in duplicatedSkills"
                        :key="i"
                        :skill="skill"
                    />
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import SkillCard from "./SkillCard.vue";

const skills = [
    { name: "JavaScript", icon: "🟨" },
    { name: "Jquery", icon: "🟨" },
    { name: "React", icon: "⚛️" },
    { name: "Vue JS", icon: "▲" },
    { name: "Tailwind", icon: "🌊" },
    { name: "Bootstrap", icon: "🟪" },
    { name: "MySQL", icon: "🐬" },
    { name: "SQlite", icon: "💾" },
    { name: "PHP", icon: "🐘" },
    { name: "Laravel", icon: "🌐" },
    { name: "Python", icon: "🐍" },
    { name: "DJango", icon: "🌱" },
];

const duplicatedSkills = [...skills, ...skills];
</script>

<style scoped>
.marquee {
    position: relative;
    width: 100%;
}

.marquee-track {
    display: flex;
    gap: 32px;
    width: max-content;
    animation: marquee 22s linear infinite;
}

.group:hover .marquee-track {
    animation-play-state: paused;
}

@keyframes marquee {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}
</style>
