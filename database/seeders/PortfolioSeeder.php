<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use App\Support\BanglaContent;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Fills the public site and adds its admin menu. Safe to run on a live
 * database: tables that already have content are left alone.
 *
 * Projects come from the public GitHub account (database/data/projects.json) and
 * experience from the CV. What the old site said but neither of those back up,
 * and repositories built on other people's templates, stay unpublished drafts.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->addAdminMenu();

        if (Profile::doesntExist()) {
            Profile::create([
                'name' => 'Md. Sojib Mia',
                'job_title' => 'Full Stack Software Developer',
                'headline' => 'Everything on this shelf is something I built.',
                'intro' => 'Full stack software developer in Dhaka. Laravel and Vue are home; I also work with Go, Rust, Python, Django, React and React Native.',
                'about' => "I like the whole job: the database, the API and the screen people actually touch. My biggest projects are a multivendor marketplace, a news portal and accounting software, all in Laravel.\n\nI started with plain HTML pages in 2023, then PHP, Vue and React, and put nearly all of it on GitHub. By day I am an Executive Software Developer at Comits Computer. I am also finishing a BBA in Finance, so invoices and ledgers are familiar ground.",
                'location' => 'Mohakhali, Dhaka 1212, Bangladesh',
                'email' => 'sojibmia24.bd@gmail.com',
                'phone' => '+8801521768736',
                'github' => 'https://github.com/sojib-miah',
                'linkedin' => 'https://www.linkedin.com/in/md-sojib-mia/',
                'facebook' => 'https://www.facebook.com/Sojib.Mia.360',
            ]);
        }

        if (Project::doesntExist()) {
            $this->projects();
        }

        if (Experience::doesntExist()) {
            $this->experiences();
        }

        if (Skill::doesntExist()) {
            $sort = 0;
            foreach ([
                'Back end' => ['PHP', 'Laravel', 'Go', 'Rust', 'Python', 'Django', 'Node.js', 'Express.js', 'REST APIs'],
                'Front end' => ['Vue.js', 'Inertia.js', 'React.js', 'Next.js', 'JavaScript', 'TypeScript', 'HTML', 'CSS', 'Tailwind CSS', 'Bootstrap'],
                'Mobile' => ['React Native'],
                'Data' => ['MySQL', 'PostgreSQL', 'MongoDB', 'SQLite', 'Redis', 'Firebase'],
                'Tools' => ['Git', 'GitHub', 'Docker', 'Linux', 'Nginx', 'AWS', 'Postman', 'VS Code'],
                'Languages' => ['Bangla (native)', 'English (proficient)'],
            ] as $category => $names) {
                foreach ($names as $name) {
                    Skill::create(['name' => $name, 'category' => $category, 'sort' => ++$sort, 'is_published' => true]);
                }
            }
        }

        if (Post::doesntExist()) {
            foreach ([
                'Asynchronous programming in JavaScript' => 'JavaScript, being a single-threaded language, can only process one task at a time...',
                'Top 20 React.js interview questions' => 'As a React developer, it is important to have a solid understanding of the framework...',
                'How to create a popover using React and Tailwind CSS' => 'Popover is a common UI element in web applications, providing a way to display...',
                'JavaScript closures explained' => 'Closures are one of the most powerful features in JavaScript...',
                'Understanding REST API design' => 'REST APIs allow systems to communicate over HTTP in a scalable way...',
                'Vue 3 Composition API guide' => 'Vue 3 introduces the Composition API to improve code organization...',
            ] as $title => $excerpt) {
                Post::create(['title' => $title, 'slug' => Post::uniqueSlug($title), 'excerpt' => $excerpt]);
            }
        }

        BanglaContent::fill();
    }

    private function projects(): void
    {
        $repositories = json_decode(file_get_contents(database_path('data/projects.json')), true);

        foreach ($repositories as $i => $project) {
            unset($project['repo']);
            Project::create([...$project, 'slug' => Project::uniqueSlug($project['title']), 'sort' => $i + 1]);
        }

        $drafts = [
            ['AI Powered Financial App', "Me and my team built an AI-powered financial mobile application. I have developed API using Express, Typescript, OpenAI, AWS, and MongoDB. Used OTP via AWS SES, Google, and Facebook for the authentication system. Built AI assistants using OpenAI's latest model and trained using our dataset. Voice messages are converted to text using AWS Transcribe. The app fetches data from Google Sheets and generates a PDF term sheet, sent via AWS SES.", ['Express', 'TypeScript', 'OpenAI', 'AWS', 'MongoDB'], 'Backend Developer'],
            ['Travel Agency App', 'I have designed and developed a full-stack web app for 2Expedition, a travel agency in Armenia. I created the UI using NextJS, Typescript, MUI, TailwindCSS, Google Maps, Sun-Editor, and React Slick. The app supports multiple languages and currencies. I developed the API using NestJS, Typescript, MySQL, TypeORM, AWS, and Nodemailer. I deployed the front-end app to AWS Amplify and the back-end app to AWS EC2.', ['NextJS', 'TypeScript', 'NestJS', 'MySQL', 'AWS', 'MUI', 'TailwindCSS', 'Google Maps', 'Sun Editor'], 'Full Stack Developer'],
            ['AI Powered Real Estate', 'My team built an AI-based real estate app using Replicate API and OpenAI. We used Express, Typescript, OpenAI, Replicate, Stripe, and Mongoose to develop the API. We utilized NextJS, Formik, TailwindCSS, and other npm libraries for the UI. We have trained multiple AI assistants using the latest GPT model and integrated Replicate API for image processing. We added role-based auth, subscription plans, Cron job scheduling, and payment integration with Stripe.', ['NextJS', 'TypeScript', 'OpenAI', 'Replicate', 'Stripe', 'MongoDB', 'Formik', 'TailwindCSS'], 'Full Stack Developer'],
            ['Newsroom Management', "My team and I developed a newspaper management dashboard application called Newsroom Management. As a front-end developer, I worked on creating the dashboard using NextJS, Material UI, Redux, Calendar, and other necessary npm libraries. We used React Redux to manage the application's state and React-hook-form and Sun Editor to handle forms.", ['NextJS', 'Redux', 'Material UI', 'Calendar', 'Sun Editor', 'React Hook Form'], 'Full Stack Developer'],
        ];

        foreach ($drafts as $i => $project) {
            Project::create([
                'title' => $project[0],
                'slug' => Project::uniqueSlug($project[0]),
                'summary' => $project[1],
                'stack' => $project[2],
                'role' => $project[3],
                'sort' => 900 + $i,
                'is_published' => false,
            ]);
        }
    }

    private function experiences(): void
    {
        $rows = [
            ['work', 'Executive Software Developer', 'Comits Computer', 'Jan 2024 – Present', true, [
                'Build and maintain web applications in Laravel and Vue.js.',
                'Write REST APIs and authentication, and look after the MySQL databases.',
                'Work with designers and back-end developers on responsive interfaces.',
                'Connect third-party APIs as part of an Agile team.',
            ]],
            ['education', 'BBA in Finance', 'Bhawal Badre Alam Govt. College', 'Ongoing', true, []],
            ['education', 'Higher Secondary Certificate, Science', 'Bhawal Badre Alam Govt. College', '2019 – 2021', true, []],
            ['education', 'Secondary School Certificate', 'Chharan Bilaterial High School', '2014 – 2020', false, []],
            ['work', 'Software Engineer I', 'ComitsBD Ltd.', 'Jan 2022 – Present', false, []],
            ['work', 'Fullstack Developer', 'Fiverr (Freelance)', 'Jun 2021 – Jan 2022', false, []],
            ['work', 'Self Employed', 'Code and build something every day.', 'Jan 2018 – Present', false, []],
        ];

        foreach ($rows as $i => [$type, $title, $organisation, $period, $published, $points]) {
            Experience::create([
                'type' => $type, 'title' => $title, 'organisation' => $organisation, 'period' => $period,
                'points' => $points, 'is_published' => $published, 'sort' => $i + 1,
            ]);
        }
    }

    private function addAdminMenu(): void
    {
        $permission = Permission::findOrCreate('portfolio.manage', 'web');
        Role::whereIn('name', ['admin', 'sup_admin'])->get()->each->givePermissionTo($permission);

        $menu = fn (string $title, string $route, string $icon, int $order, ?int $parent = null) => Menu::firstOrCreate(
            ['route' => $route, 'title' => $title],
            ['parent_id' => $parent, 'icon' => $icon, 'order_by' => $order, 'status' => 1, 'permission_class' => ['portfolio.manage']],
        )->id;

        $parent = $menu('Portfolio', '#', 'fas fa-briefcase', 2);
        $ids = [
            $parent,
            $menu('Profile', 'admin/portfolio/profile', 'fas fa-id-card', 1, $parent),
            $menu('Projects', 'admin/portfolio/projects', 'fas fa-diagram-project', 2, $parent),
            $menu('Experience', 'admin/portfolio/experiences', 'fas fa-timeline', 3, $parent),
            $menu('Skills', 'admin/portfolio/skills', 'fas fa-code', 4, $parent),
            $menu('Blog posts', 'admin/portfolio/posts', 'fas fa-pen-nib', 5, $parent),
        ];

        User::role(['admin'])->get()->each(fn (User $user) => $user->menus()->syncWithoutDetaching($ids));
    }
}
