<template>
    <section
        id="experience"
        class="relative py-32 overflow-hidden bg-[radial-gradient(circle_at_top,_#15164a_0%,_#090a1f_45%,_#050510_100%)]"
    >
        <!-- Grid background -->
        <div
            class="absolute inset-0 pointer-events-none opacity-20 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px), linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:90px_90px]"
        ></div>

        <!-- Title -->
        <div class="relative z-10 text-center mb-20">
            <span
                class="inline-block px-6 py-2 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-lg shadow-lg"
            >
                Experiences
            </span>
        </div>

        <!-- Content -->
        <div
            class="relative z-10 max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center"
        >
            <!-- Images -->
            <div class="relative flex justify-center">
                <img
                    src="/public/storage/images/profile/laptop.png"
                    alt="Laptop"
                    class="w-[420px] animate-float-slow drop-shadow-2xl"
                />

                <img
                    src="/public/storage/images/profile/glass.png"
                    alt="Glass"
                    class="absolute -top-10 -left-6 w-28 animate-float-fast drop-shadow-xl"
                />
            </div>

            <!-- Experience cards -->
            <div class="space-y-8">
                <ExperienceCard
                    date="Jan 2022 – Present"
                    title="SOFTWARE ENGINEER I"
                    company="ComitsBD Ltd."
                />

                <ExperienceCard
                    date="Jun 2021 – Jan 2022"
                    title="FULLSTACK DEVELOPER"
                    company="Fiverr (Freelance)"
                />

                <ExperienceCard
                    date="Jan 2018 – Present"
                    title="SELF EMPLOYED"
                    company="Code and build something every day."
                />
            </div>
        </div>
    </section>
</template>

<script setup>
import ExperienceCard from "./ExperienceCard.vue";
</script>

<style scoped>
@keyframes floatSlow {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-14px);
    }
}

@keyframes floatFast {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-22px);
    }
}

.animate-float-slow {
    animation: floatSlow 6s ease-in-out infinite;
}

.animate-float-fast {
    animation: floatFast 4s ease-in-out infinite;
}
</style>
