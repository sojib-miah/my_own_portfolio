<template>
    <section
        id="education"
        class="relative py-32 bg-[radial-gradient(circle_at_top,_#15164a_0%,_#090a1f_45%,_#050510_100%)]"
    >
        <div class="text-center mb-24">
            <span
                class="inline-block px-6 py-2 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-lg shadow-lg"
            >
                Educations
            </span>
        </div>

        <div class="max-w-7xl mx-auto flex flex-wrap justify-between px-6">
            <div class="relative flex justify-center">
                <EducationIllustration />
            </div>

            <div class="space-y-8">
                <EducationCard
                    v-for="(edu, i) in educations"
                    :key="i"
                    :edu="edu"
                />
            </div>
        </div>
    </section>
</template>

<script setup>
import EducationCard from "./EducationCard.vue";
import EducationIllustration from "./EducationIllustration.vue";

const educations = [
    {
        year: "2022 - Present",
        degree: "BACHELOR DEGREE",
        institute: "Bhawal Badre Alam Govt. College",
    },
    {
        year: "2020 - 2022",
        degree: "HIGHER SECONDARY CERTIFICATE",
        institute: "Bhawal Badre Alam Govt. College",
    },
    {
        year: "2014 - 2020",
        degree: "SECONDARY SCHOOL CERTIFICATE",
        institute: "Chharan Bilaterial High School",
    },
];
</script>
