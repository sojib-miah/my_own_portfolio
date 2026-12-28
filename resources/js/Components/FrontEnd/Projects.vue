<template>
  <section
    id="projects"
    class="relative py-32
    bg-[radial-gradient(circle_at_top,_#15164a_0%,_#090a1f_45%,_#050510_100%)]"
  >
    <div class="max-w-6xl mx-auto px-6 mb-24">
      <span
        class="inline-block px-6 py-2 rounded-full
        bg-gradient-to-r from-purple-600 to-indigo-600
        text-white text-lg shadow-lg"
      >
        PROJECTS
      </span>
    </div>

    <div class="relative max-w-4xl mx-auto px-6 space-y-20">
      <ProjectCard
        v-for="(project, i) in projects"
        :key="i"
        :project="project"
      />
    </div>
  </section>
</template>

<script setup>
import ProjectCard from "./ProjectCard.vue"

const projects = [
  {
    title: "AI Powered Financial App",
    role: "Backend Developer",
    description:
      "Me and my team built an AI-powered financial mobile application. I have developed API using Express, Typescript, OpenAI, AWS, and MongoDB. Used OTP via AWS SES, Google, and Facebook for the authentication system. Built AI assistants using OpenAI's latest model and trained using our dataset. Voice messages are converted to text using AWS Transcribe. The app fetches data from Google Sheets and generates a PDF term sheet, sent via AWS SES.",
    tools: [
      "ReactJs","VueJs","PHP","Laravel","Python","Django",
      "MySQL","SQLite","Git","Github","HTML","CSS","JavaScript","JQuery"
    ]
  },
  {
    title: "Travel Agency App",
    role: "Full Stack Developer",
    description:
      "I have designed and developed a full-stack web app for 2Expedition, a travel agency in Armenia. I created the UI using NextJS, Typescript, MUI, TailwindCSS, Google Maps, Sun-Editor, and React Slick. The app supports multiple languages and currencies. I developed the API using NestJS, Typescript, MySQL, TypeORM, AWS, and Nodemailer. I deployed the front-end app to AWS Amplify and the back-end app to AWS EC2.",
    tools: [
      "NextJS","TypeScript","NestJS","MySQL",
      "AWS","MUI","TailwindCSS","Google Maps","Sun Editor"
    ]
  },
  {
    title: "AI Powered Real Estate",
    role: "Full Stack Developer",
    description:
      "My team built an AI-based real estate app using Replicate API and OpenAI. We used Express, Typescript, OpenAI, Replicate, Stripe, and Mongoose to develop the API. We utilized NextJS, Formik, TailwindCSS, and other npm libraries for the UI. We have trained multiple AI assistants using the latest GPT model and integrated Replicate API for image processing. We added role-based auth, subscription plans, Cron job scheduling, and payment integration with Stripe.",
    tools: [
      "NextJS","TypeScript","OpenAI","Replicate",
      "Stripe","MongoDB","Formik","TailwindCSS"
    ]
  },
  {
    title: "Newsroom Management",
    role: "Full Stack Developer",
    description:
      "My team and I developed a newspaper management dashboard application called Newsroom Management. As a front-end developer, I worked on creating the dashboard using NextJS, Material UI, Redux, Calendar, and other necessary npm libraries. We used React Redux to manage the application's state and React-hook-form and Sun Editor to handle forms.",
    tools: [
      "NextJS","Redux","Material UI",
      "Calendar","Sun Editor","React Hook Form"
    ]
  }
]
</script>
