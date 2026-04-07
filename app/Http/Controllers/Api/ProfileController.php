<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json($request->user()->load('profile.faculty', 'profile.department'));
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:50'],
            'state' => ['nullable', 'string', 'max:100'],
            'lga' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'jamb_reg_no' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = $request->user();
        $user->update(['phone' => $data['phone'] ?? $user->phone]);
        unset($data['phone']);

        $user->profile()->updateOrCreate(['user_id' => $user->id], $data);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'update_profile',
            'entity_type' => 'applicant_profile',
            'entity_id' => $user->profile?->id,
            'payload_json' => $data,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' => $user->fresh()->load('profile.faculty', 'profile.department'),
        ]);
    }
}