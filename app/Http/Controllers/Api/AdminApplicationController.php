<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminApplicationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('admin-only');

        $applications = Application::with(['user.profile.department', 'documents'])
            ->latest()
            ->paginate(20);

        return response()->json($applications);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        Gate::authorize('admin-only');

        $application = Application::with(['user.profile.faculty', 'user.profile.department', 'documents', 'reviewer'])
            ->findOrFail($id);

        return response()->json(['data' => $application]);
    }

    public function decision(Request $request, int $id): JsonResponse
    {
        Gate::authorize('admin-only');

        $data = $request->validate([
            'status' => ['required', 'in:under_review,approved,rejected'],
            'remarks' => ['nullable', 'string'],
        ]);

        $application = Application::findOrFail($id);
        $application->update([
            'status' => $data['status'],
            'remarks' => $data['remarks'] ?? null,
            'reviewed_at' => now(),
            'reviewer_id' => $request->user()->id,
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'application_decision',
            'entity_type' => 'application',
            'entity_id' => $application->id,
            'payload_json' => $data,
        ]);

        return response()->json([
            'message' => 'Application updated successfully.',
            'data' => $application->fresh(['user', 'documents', 'reviewer']),
        ]);
    }
}