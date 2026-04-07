<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'academic_session' => ['required', 'string', 'max:20'],
            'submit' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        $application = Application::firstOrCreate(
            [
                'user_id' => $user->id,
                'academic_session' => $data['academic_session'],
            ],
            [
                'application_no' => 'APP-' . now()->format('Y') . '-' . strtoupper(Str::random(8)),
                'status' => 'draft',
            ]
        );

        if (($data['submit'] ?? false) === true) {
            $application->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
        }

        // AuditLog::create([
        //     'user_id' => $user->id,
        //     'action' => 'save_application',
        //     'entity_type' => 'application',
        //     'entity_id' => $application->id,
        //     'payload_json' => $data,
        // ]);

        return response()->json([
            'message' => 'Application saved successfully.',
            'data' => $application->load('documents'),
        ], 201);
    }

    public function current(Request $request): JsonResponse
    {
        $application = Application::where('user_id', $request->user()->id)
            ->latest()
            ->with('documents');
    }
}