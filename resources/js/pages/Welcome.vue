<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Project = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    created_at: string;
};

defineProps<{ projects: Project[] }>();

const skills = [
    'Vue.js',
    'Laravel',
    'PHP',
    'JavaScript',
    'Information Systems',
    'Database Design',
];

function formatDate(value: string): string {
    return new Intl.DateTimeFormat('en', {
        month: 'short',
        year: 'numeric',
    }).format(new Date(value));
}
</script>

<template>
    <Head title="Nino Carl M. Larang | Portfolio" />

    <main class="min-h-screen bg-slate-950 text-slate-100">
        <nav
            class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/85 backdrop-blur"
        >
            <div
                class="mx-auto flex max-w-[1070px] items-center justify-between px-5 py-7"
            >
                <a href="#" class="text-lg font-semibold tracking-tight"
                    >Nino Carl<span class="text-cyan-400">.</span></a
                >
                <div class="flex items-center gap-5 text-sm text-slate-300">
                    <a href="#about" class="hidden hover:text-white sm:inline"
                        >About</a
                    >
                    <a href="#skills" class="hidden hover:text-white sm:inline"
                        >Skills</a
                    >
                    <a href="#projects" class="hover:text-white">Projects</a>
                    <Link
                        href="/login"
                        class="rounded-full border border-cyan-400/40 px-4 py-2 font-medium text-cyan-300 hover:bg-cyan-400/10"
                    >
                        Owner login
                    </Link>
                </div>
            </div>
        </nav>

        <section
            class="mx-auto grid max-w-[1070px] items-start gap-12 px-5 pt-[167px] pb-24 lg:grid-cols-[minmax(0,565px)_350px] lg:gap-[100px]"
        >
            <div>
                <p
                    class="mb-5 inline-flex rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm text-cyan-300"
                >
                    4th-year BSIS student · Aspiring IT professional
                </p>
                <h1
                    class="max-w-[580px] text-5xl leading-tight font-semibold tracking-tight sm:text-6xl"
                >
                    Hi! I'm
                    <span class="text-cyan-400">Nino Carl M.<br />Larang.</span>
                </h1>
                <p
                    class="mt-6 max-w-2xl text-lg leading-8 text-slate-300 sm:text-xl"
                >
                    I build practical web solutions and information systems
                    while continuously learning new technologies.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="#projects"
                        class="rounded-full bg-cyan-400 px-6 py-3 font-semibold text-slate-950 hover:bg-cyan-300"
                    >
                        View my projects
                    </a>
                    <a
                        href="#about"
                        class="rounded-full border border-slate-700 px-6 py-3 font-semibold hover:border-slate-500"
                    >
                        Learn more
                    </a>
                </div>
            </div>

            <div
                class="relative mx-auto w-full max-w-[350px] lg:mx-0 lg:justify-self-end"
            >
                <div
                    class="absolute -inset-4 rounded-[2rem] bg-cyan-400/10 blur-2xl"
                ></div>
                <img
                    src="/images/profile.jpg"
                    alt="Portrait of Nino Carl M. Larang"
                    class="relative aspect-square w-full rounded-[2rem] border border-white/10 object-cover shadow-2xl"
                />
            </div>
        </section>

        <section id="about" class="border-y border-white/10 bg-white/[0.02]">
            <div
                class="mx-auto grid max-w-6xl gap-10 px-5 py-20 md:grid-cols-2"
            >
                <div>
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-cyan-400 uppercase"
                    >
                        About me
                    </p>
                    <h2 class="mt-3 text-3xl font-semibold sm:text-4xl">
                        Learning, creating, and solving problems through
                        technology.
                    </h2>
                </div>
                <div class="space-y-5 text-lg leading-8 text-slate-300">
                    <p>
                        I am a 4th-year BSIS student passionate about web
                        development, information systems, and creating practical
                        digital solutions.
                    </p>
                    <p>
                        I enjoy exploring technology, listening to music,
                        discovering new things, and working on creative projects
                        that improve my technical and teamwork skills.
                    </p>
                </div>
            </div>
        </section>

        <section id="skills" class="mx-auto max-w-6xl px-5 py-20">
            <p
                class="text-sm font-semibold tracking-[0.2em] text-cyan-400 uppercase"
            >
                Skills & tools
            </p>
            <h2 class="mt-3 text-3xl font-semibold sm:text-4xl">
                What I work with
            </h2>
            <div class="mt-8 grid gap-3 sm:grid-cols-2 md:grid-cols-3">
                <div
                    v-for="skill in skills"
                    :key="skill"
                    class="rounded-2xl border border-white/10 bg-white/[0.03] px-5 py-4 text-slate-200"
                >
                    {{ skill }}
                </div>
            </div>
        </section>

        <section id="projects" class="border-t border-white/10 bg-slate-900/40">
            <div class="mx-auto max-w-6xl px-5 py-20">
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <div>
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-cyan-400 uppercase"
                        >
                            Latest work
                        </p>
                        <h2 class="mt-3 text-3xl font-semibold sm:text-4xl">
                            Selected projects
                        </h2>
                    </div>
                    <p class="max-w-md text-slate-400">
                        The most recently saved projects appear here after the
                        portfolio owner updates the dashboard.
                    </p>
                </div>

                <div
                    v-if="projects.length"
                    class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="project in projects"
                        :key="project.id"
                        class="flex min-h-64 flex-col rounded-3xl border border-white/10 bg-slate-950 p-6"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <span
                                v-if="project.category"
                                class="rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-semibold text-cyan-300"
                            >
                                {{ project.category }}
                            </span>
                            <span class="text-xs text-slate-500">
                                {{ formatDate(project.created_at) }}
                            </span>
                        </div>
                        <h3 class="mt-5 text-xl font-semibold">
                            {{ project.title }}
                        </h3>
                        <p class="mt-3 flex-1 leading-7 text-slate-400">
                            {{
                                project.description ||
                                'A project saved to my portfolio.'
                            }}
                        </p>
                        <a
                            v-if="project.project_url"
                            :href="project.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-6 inline-flex items-center gap-2 font-semibold text-cyan-300 hover:text-cyan-200"
                        >
                            Visit project <span aria-hidden="true">↗</span>
                        </a>
                    </article>
                </div>

                <div
                    v-else
                    class="mt-10 rounded-3xl border border-dashed border-slate-700 px-6 py-14 text-center text-slate-400"
                >
                    No projects have been saved yet.
                </div>
            </div>
        </section>

        <footer class="border-t border-white/10">
            <div
                class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between"
            >
                <p>© {{ new Date().getFullYear() }} Nino Carl M. Larang</p>
                <p>Built with Laravel, Inertia, and Vue.</p>
            </div>
        </footer>
    </main>
</template>
