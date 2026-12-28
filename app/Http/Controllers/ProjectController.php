<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    private function manageProjectsRedirect(): RedirectResponse
    {
        return redirect()->to(
            URL::temporarySignedRoute(
                'projects.manage',
                now()->addMinutes(5),
            ),
        );
    }

    public function portfolio(): Response
    {
        return Inertia::render('Welcome', [
            'projects' => Project::query()
                ->latest()
                ->limit(6)
                ->get(['id', 'title', 'description', 'category', 'project_url', 'created_at']),
        ]);
    }

    public function index(): Response
    {
        return Inertia::render('ManageProjects', [
            'projects' => Project::query()
                ->latest()
                ->get(['id', 'title', 'description', 'category', 'project_url', 'created_at']),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::create($request->validated());

        return $this->manageProjectsRedirect()
            ->with('toast', [
                'type' => 'success',
                'message' => 'Project added successfully.',
            ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return $this->manageProjectsRedirect()
            ->with('toast', [
                'type' => 'success',
                'message' => 'Project updated successfully.',
            ]);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return $this->manageProjectsRedirect()
            ->with('toast', [
                'type' => 'success',
                'message' => 'Project deleted successfully.',
            ]);
    }
}
