<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';

type Project = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    created_at: string;
};

type ProjectForm = {
    title: string;
    description: string;
    category: string;
    project_url: string;
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Manage Projects',
                href: '/manage-projects',
            },
        ],
    },
});

const props = defineProps<{ projects: Project[] }>();

const form = reactive<ProjectForm>({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

const editingProject = ref<Project | null>(null);
const formErrors = ref<Record<string, string>>({});
const isSubmitting = ref(false);

const inputClasses = {
    outer: 'mb-5',
    label: 'mb-2 block text-sm font-medium text-slate-700',
    input:
        'w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20',
    message: 'mt-1 text-sm text-red-600',
};

function resetForm(): void {
    editingProject.value = null;
    formErrors.value = {};
    Object.assign(form, {
        title: '',
        description: '',
        category: '',
        project_url: '',
    });
}

function editProject(project: Project): void {
    editingProject.value = project;
    formErrors.value = {};
    Object.assign(form, {
        title: project.title,
        description: project.description ?? '',
        category: project.category ?? '',
        project_url: project.project_url ?? '',
    });
}

function submitProject(): void {
    isSubmitting.value = true;
    formErrors.value = {};

    const options = {
        preserveScroll: true,
        onError: (errors: Record<string, string>) => {
            formErrors.value = errors;
        },
        onSuccess: resetForm,
        onFinish: () => {
            isSubmitting.value = false;
        },
    };

    if (editingProject.value) {
        router.put(
            `/projects/${editingProject.value.id}`,
            { ...form },
            options,
        );
        return;
    }

    router.post('/projects', { ...form }, options);
}

function deleteProject(project: Project): void {
    if (!window.confirm(`Delete "${project.title}"?`)) {
        return;
    }

    router.delete(`/projects/${project.id}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="space-y-8 p-4 md:p-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">
                Portfolio dashboard
            </p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">
                Manage Projects
            </h1>
            <p class="mt-2 max-w-2xl text-slate-600">
                Add, edit, or remove projects. Changes are shown on the public
                portfolio after a refresh.
            </p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)]">
            <section class="rounded-2xl border bg-white p-5 shadow-sm md:p-6">
                <h2 class="text-xl font-semibold text-slate-950">
                    {{ editingProject ? 'Edit project' : 'Add a project' }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Title is required. The remaining fields are optional.
                </p>

                <FormKit
                    v-model="form"
                    type="form"
                    :actions="false"
                    :errors="Object.values(formErrors)"
                    @submit="submitProject"
                    class="mt-6"
                >
                    <FormKit
                        name="title"
                        type="text"
                        label="Project title"
                        placeholder="My portfolio project"
                        validation="required"
                        validation-visibility="blur"
                        :errors="
                            formErrors.title ? [formErrors.title] : []
                        "
                        :classes="inputClasses"
                    />
                    <FormKit
                        name="description"
                        type="textarea"
                        label="Description"
                        placeholder="What does this project do?"
                        rows="4"
                        :errors="
                            formErrors.description
                                ? [formErrors.description]
                                : []
                        "
                        :classes="inputClasses"
                    />
                    <FormKit
                        name="category"
                        type="text"
                        label="Category"
                        placeholder="Web application"
                        :errors="
                            formErrors.category
                                ? [formErrors.category]
                                : []
                        "
                        :classes="inputClasses"
                    />
                    <FormKit
                        name="project_url"
                        type="url"
                        label="Project URL"
                        placeholder="https://example.com"
                        validation="url"
                        validation-visibility="blur"
                        :errors="
                            formErrors.project_url
                                ? [formErrors.project_url]
                                : []
                        "
                        :classes="inputClasses"
                    />

                    <div class="flex flex-wrap gap-3">
                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="rounded-xl bg-cyan-600 px-5 py-3 font-semibold text-white hover:bg-cyan-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{
                                isSubmitting
                                    ? 'Saving...'
                                    : editingProject
                                      ? 'Update project'
                                      : 'Add project'
                            }}
                        </button>
                        <button
                            v-if="editingProject"
                            type="button"
                            class="rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-50"
                            @click="resetForm"
                        >
                            Cancel
                        </button>
                    </div>
                </FormKit>
            </section>

            <section class="rounded-2xl border bg-white p-5 shadow-sm md:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-950">
                            Saved projects
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ props.projects.length }} project{{
                                props.projects.length === 1 ? '' : 's'
                            }}
                        </p>
                    </div>
                    <a
                        href="/"
                        target="_blank"
                        class="text-sm font-semibold text-cyan-700 hover:text-cyan-600"
                    >
                        View portfolio ↗
                    </a>
                </div>

                <div
                    v-if="props.projects.length"
                    class="mt-6 divide-y divide-slate-100"
                >
                    <article
                        v-for="project in props.projects"
                        :key="project.id"
                        class="py-5 first:pt-0"
                    >
                        <div
                            class="flex flex-col justify-between gap-4 sm:flex-row"
                        >
                            <div>
                                <div
                                    class="flex flex-wrap items-center gap-2"
                                >
                                    <h3 class="font-semibold text-slate-950">
                                        {{ project.title }}
                                    </h3>
                                    <span
                                        v-if="project.category"
                                        class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600"
                                    >
                                        {{ project.category }}
                                    </span>
                                </div>
                                <p
                                    v-if="project.description"
                                    class="mt-2 max-w-2xl text-sm leading-6 text-slate-600"
                                >
                                    {{ project.description }}
                                </p>
                                <a
                                    v-if="project.project_url"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 inline-block text-sm text-cyan-700 hover:underline"
                                >
                                    {{ project.project_url }}
                                </a>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <button
                                    type="button"
                                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                                    @click="editProject(project)"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50"
                                    @click="deleteProject(project)"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <div
                    v-else
                    class="mt-6 rounded-xl border border-dashed border-slate-300 px-5 py-12 text-center text-slate-500"
                >
                    No projects saved yet. Use the form to add one.
                </div>
            </section>
        </div>
    </div>
</template>
