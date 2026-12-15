<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Validation rules shared by the store and update actions.
     */
    private const RULES = [
        'title'       => 'required|max:255',
        'description' => 'required',
        'status'      => 'required|in:pending,in_progress,completed',
    ];

    /**
     * Display a listing of projects.
     */
    public function index(): View
    {
        $projects = Project::latest()->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a project.
     */
    public function create(): View
    {
        return view('projects.create');
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request): RedirectResponse
    {
        Project::create($request->validate(self::RULES));

        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }

    /**
     * Display the given project.
     */
    public function show(Project $project): View
    {
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the given project.
     */
    public function edit(Project $project): View
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the given project.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($request->validate(self::RULES));

        return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
    }

    /**
     * Delete the given project.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }
}
