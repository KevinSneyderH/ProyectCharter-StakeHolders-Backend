<?php

namespace App\Http\Controllers;

use App\Http\Requests\Charter\GradeCharterRequest;
use App\Models\Grade;
use App\Models\ProjectCharter;
use App\Notifications\CharterGradedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * POST /api/charters/{charter}/grade
     *
     * El profesor califica un charter enviado.
     * Si ya tiene calificación, la actualiza (re-calificación).
     */
    public function store(GradeCharterRequest $request, ProjectCharter $charter): JsonResponse
    {
        if ($charter->status === 'draft') {
            return response()->json([
                'message' => 'No puedes calificar un charter que no ha sido enviado.',
            ], 422);
        }

        $data = $request->validated();

        // Upsert: crear o actualizar la calificación
        $grade = Grade::updateOrCreate(
            ['project_charter_id' => $charter->id],
            [
                'professor_id'             => $request->user()->id,
                'score'                    => $data['score'],
                'general_feedback'         => $data['general_feedback'],
                'feedback_identification'  => $data['feedback_identification'] ?? null,
                'feedback_versions'        => $data['feedback_versions'] ?? null,
                'feedback_description'     => $data['feedback_description'] ?? null,
                'feedback_product'         => $data['feedback_product'] ?? null,
                'feedback_requirements'    => $data['feedback_requirements'] ?? null,
                'feedback_objectives'      => $data['feedback_objectives'] ?? null,
                'feedback_pm'              => $data['feedback_pm'] ?? null,
                'feedback_milestones'      => $data['feedback_milestones'] ?? null,
                'feedback_organizations'   => $data['feedback_organizations'] ?? null,
                'feedback_risks'           => $data['feedback_risks'] ?? null,
                'feedback_budget'          => $data['feedback_budget'] ?? null,
                'graded_at'                => now(),
            ]
        );

        // Actualizar estado del charter
        $charter->update(['status' => 'graded']);

        // Notificar al estudiante
        $charter->user->notify(new CharterGradedNotification($charter, $grade));

        return response()->json([
            'message' => 'Charter calificado correctamente.',
            'data'    => [
                'id'         => $grade->id,
                'score'      => $grade->score,
                'graded_at'  => $grade->graded_at->toIso8601String(),
                'professor'  => ['id' => $request->user()->id, 'name' => $request->user()->name],
            ],
        ]);
    }

    /**
     * GET /api/charters/{charter}/grade
     *
     * Devuelve la calificación de un charter (accesible por el estudiante dueño y cualquier profesor).
     */
    public function show(Request $request, ProjectCharter $charter): JsonResponse
    {
        $user = $request->user();

        if ($user->isStudent() && ! $charter->isOwner($user)) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        if (! $charter->grade) {
            return response()->json(['message' => 'Este charter aún no ha sido calificado.'], 404);
        }

        $grade = $charter->grade->load('professor:id,name');

        return response()->json([
            'data' => [
                'id'                      => $grade->id,
                'score'                   => $grade->score,
                'general_feedback'        => $grade->general_feedback,
                'feedback_identification' => $grade->feedback_identification,
                'feedback_versions'       => $grade->feedback_versions,
                'feedback_description'    => $grade->feedback_description,
                'feedback_product'        => $grade->feedback_product,
                'feedback_requirements'   => $grade->feedback_requirements,
                'feedback_objectives'     => $grade->feedback_objectives,
                'feedback_pm'             => $grade->feedback_pm,
                'feedback_milestones'     => $grade->feedback_milestones,
                'feedback_organizations'  => $grade->feedback_organizations,
                'feedback_risks'          => $grade->feedback_risks,
                'feedback_budget'         => $grade->feedback_budget,
                'graded_at'               => $grade->graded_at->toIso8601String(),
                'professor'               => $grade->professor ? ['id' => $grade->professor->id, 'name' => $grade->professor->name] : null,
            ],
        ]);
    }
}
