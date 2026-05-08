<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\WorkLog;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //

    public function index(){
        return Project::withCount('workLogs')->latest()->get();
    }
    public function show(Project $project){
        return $project->load('workLogs');
    }

    public function store(Request $request){
        $project = Project::query()->create($request->validated());

        return ProjectResource::make($project);
    }

    public function update(Request $request, Project $project){
        $project->update($request->validated());
        return ProjectResource::make($project);
    }
    public function destroy(Project $project){
        $project->delete();
        return response()->json([
            'message' => 'Project deleted'
    ]);
    }

    public function summary(Project $project){
        $project->load('users');
        $totalHours = $project->workLogs()->sum('hours');

        return response()->json([
            'project_id' => $project->id,
            'project_name' => $project->name,
            'status' => $project->status,
            'totalHours' => (float) $totalHours,
            'users_count' => $project->users()->count(),
        ]);
    }

    public function stats(){
        return response()->json([
            'active' => Project::query()->where('status', 'active')->count(),
            'finished' => Project::query()->where('status', 'finished')->count(),
            'hours' => WorkLog::query()->sum('hours'),
        ]);
    }

    public function addUserToProject(Project $project, Request $request){

        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $project->users()->attach($request->userId);
        return response()->json([
            'message' => 'User added to project'
        ]);
    }

    public function removeUserFromProject(Project $project, Request $request){
        $project->users()->detach($request->userId);
        return response()->json([
            'message' => 'User removed from project'
        ]);
    }

}
