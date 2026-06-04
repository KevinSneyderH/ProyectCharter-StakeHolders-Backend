<?php

namespace App\Http\Controllers;

use App\Http\Requests\Charter\StoreCharterRequest;
use App\Models\CharterMilestone;
use App\Models\CharterObjective;
use App\Models\CharterOrganization;
use App\Models\CharterPhase;
use App\Models\CharterPhaseDeliverable;
use App\Models\CharterRisk;
use App\Models\CharterVersion;
use App\Models\ProjectCharter;
use App\Notifications\CharterSubmittedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class ProjectCharterController extends Controller
{
    /**
     * GET /api/charters
     *
     * Estudiante → sus propias entregas.
     * Profesor   → todas las entregas enviadas/calificadas.
     */
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $query = ProjectCharter::with(['user:id,name,email', 'grade'])
            ->latest();

        if ($user->isStudent()) {
            $query->where('user_id', $user->id);
        } else {
            // El profesor solo ve las que están enviadas o calificadas
            $query->whereIn('status', ['submitted', 'graded']);
        }

        $charters = $query->get()->map(fn($c) => $this->summaryResource($c));

        return response()->json(['data' => $charters]);
    }

    /**
     * POST /api/charters
     *
     * Crea un nuevo Project Charter (borrador).
     * El cuerpo es el payload completo del wizard del frontend.
     */
    public function store(StoreCharterRequest $request): JsonResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, &$charter) {
            // 1. Registro principal
            $charter = ProjectCharter::create([
                'user_id'                    => $request->user()->id,
                'project_name'               => $data['projectName'],
                'project_acronym'            => $data['projectAcronym'],
                'general_description'        => $data['generalDescription'],
                'location'                   => $data['location'],
                'duration'                   => $data['duration'],
                'product_definition'         => $data['productDefinition'],
                'solution_architecture'      => $data['solutionArchitecture'],
                'project_phases'             => $data['projectPhases'],
                'sponsor_requirements'       => $data['sponsorRequirements'],
                'client_requirements'        => $data['clientRequirements'],
                'functional_requirements'    => $data['functionalRequirements'],
                'non_functional_requirements'=> $data['nonFunctionalRequirements'],
                'quality_requirements'       => $data['qualityRequirements'],
                'pm_name'                    => $data['pmName'],
                'pm_reports_to'              => $data['pmReportsTo'],
                'pm_authority'               => $data['pmAuthority'],
                'pm_supervises'              => $data['pmSupervises'],
                'total_budget'               => $data['totalBudget'],
                'sponsor_name'               => $data['sponsorName'],
                'sponsor_company'            => $data['sponsorCompany'],
                'sponsor_position'           => $data['sponsorPosition'],
                'sponsor_date'               => $data['sponsorDate'],
                'status'                     => 'submitted',
                'submitted_at'               => now(),
            ]);

            // 2. Versiones
            foreach ($data['versions'] as $i => $v) {
                CharterVersion::create([
                    'project_charter_id' => $charter->id,
                    'version'    => $v['version'],
                    'made_by'    => $v['madeBy'],
                    'reviewed_by'=> $v['reviewedBy'],
                    'approved_by'=> $v['approvedBy'],
                    'date'       => $v['date'],
                    'reason'     => $v['reason'],
                    'sort_order' => $i,
                ]);
            }

            // 3. Objetivos
            foreach ($data['objectives'] as $o) {
                CharterObjective::create([
                    'project_charter_id' => $charter->id,
                    'concept'          => $o['concept'],
                    'objective'        => $o['objective'],
                    'success_criteria' => $o['successCriteria'],
                ]);
            }

            // 4. Fases y entregables
            foreach ($data['phases'] as $i => $phase) {
                $charterPhase = CharterPhase::create([
                    'project_charter_id'  => $charter->id,
                    'title'               => $phase['title'],
                    'description'         => $phase['description'],
                    'start_date'          => $phase['startDate'],
                    'end_date'            => $phase['endDate'],
                    'responsibles_count'  => $phase['responsiblesCount'],
                    'status'              => $phase['status'],
                    'progress'            => $phase['progress'],
                    'sort_order'          => $i,
                ]);

                foreach ($phase['deliverables'] as $j => $deliverable) {
                    CharterPhaseDeliverable::create([
                        'charter_phase_id' => $charterPhase->id,
                        'name'             => $deliverable['name'],
                        'responsible'      => $deliverable['responsible'],
                        'due_date'         => $deliverable['dueDate'],
                        'priority'         => $deliverable['priority'],
                        'status'           => $deliverable['status'],
                        'sort_order'       => $j,
                    ]);
                }
            }

            // 5. Hitos
            foreach ($data['milestones'] as $i => $m) {
                CharterMilestone::create([
                    'project_charter_id' => $charter->id,
                    'name'           => $m['name'],
                    'scheduled_date' => $m['scheduledDate'],
                    'sort_order'     => $i,
                ]);
            }

            // 6. Organizaciones
            foreach ($data['organizations'] as $i => $org) {
                CharterOrganization::create([
                    'project_charter_id' => $charter->id,
                    'name_or_group' => $org['nameOrGroup'],
                    'role'          => $org['role'],
                    'sort_order'    => $i,
                ]);
            }

            // 7. Riesgos
            foreach ($data['risks'] as $i => $r) {
                CharterRisk::create([
                    'project_charter_id' => $charter->id,
                    'type'        => $r['type'],
                    'description' => $r['description'],
                    'sort_order'  => $i,
                ]);
            }
        });

        // Notificar a todos los profesores
        $professors = User::where('role', 'professor')->get();
        Notification::send($professors, new CharterSubmittedNotification($charter));

        return response()->json([
            'message' => 'Project Charter enviado correctamente.',
            'data'    => $this->summaryResource($charter),
        ], 201);
    }

    /**
     * GET /api/charters/{charter}
     * Devuelve el charter completo con todas sus relaciones.
     */
    public function show(Request $request, ProjectCharter $charter): JsonResponse
    {
        $user = $request->user();

        // Estudiante solo puede ver el suyo; profesor puede ver cualquiera enviado
        if ($user->isStudent() && ! $charter->isOwner($user)) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $charter->load([
            'versions',
            'objectives',
            'phases.deliverables',
            'milestones',
            'organizations',
            'risks',
            'grade.professor:id,name',
            'user:id,name,email',
        ]);

        return response()->json(['data' => $this->fullResource($charter)]);
    }

    /**
     * DELETE /api/charters/{charter}
     * Solo el estudiante puede eliminar su propio borrador (no si ya fue calificado).
     */
    public function destroy(Request $request, ProjectCharter $charter): JsonResponse
    {
        $user = $request->user();

        if (! $charter->isOwner($user)) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        if ($charter->status === 'graded') {
            return response()->json(['message' => 'No puedes eliminar un charter ya calificado.'], 422);
        }

        $charter->delete();

        return response()->json(['message' => 'Charter eliminado.']);
    }

    // ── Resource formatters ───────────────────────────────────────────────────

    private function summaryResource(ProjectCharter $c): array
    {
        return [
            'id'              => $c->id,
            'project_name'    => $c->project_name,
            'project_acronym' => $c->project_acronym,
            'status'          => $c->status,
            'submitted_at'    => $c->submitted_at?->toIso8601String(),
            'created_at'      => $c->created_at->toIso8601String(),
            'student'         => $c->user ? ['id' => $c->user->id, 'name' => $c->user->name, 'email' => $c->user->email] : null,
            'grade'           => $c->grade ? ['score' => $c->grade->score, 'graded_at' => $c->grade->graded_at?->toIso8601String()] : null,
        ];
    }

    private function fullResource(ProjectCharter $c): array
    {
        return [
            'id'                          => $c->id,
            'project_name'                => $c->project_name,
            'project_acronym'             => $c->project_acronym,
            'general_description'         => $c->general_description,
            'location'                    => $c->location,
            'duration'                    => $c->duration,
            'product_definition'          => $c->product_definition,
            'solution_architecture'       => $c->solution_architecture,
            'project_phases'              => $c->project_phases,
            'sponsor_requirements'        => $c->sponsor_requirements,
            'client_requirements'         => $c->client_requirements,
            'functional_requirements'     => $c->functional_requirements,
            'non_functional_requirements' => $c->non_functional_requirements,
            'quality_requirements'        => $c->quality_requirements,
            'pm_name'                     => $c->pm_name,
            'pm_reports_to'               => $c->pm_reports_to,
            'pm_authority'                => $c->pm_authority,
            'pm_supervises'               => $c->pm_supervises,
            'total_budget'                => $c->total_budget,
            'sponsor_name'                => $c->sponsor_name,
            'sponsor_company'             => $c->sponsor_company,
            'sponsor_position'            => $c->sponsor_position,
            'sponsor_date'                => $c->sponsor_date?->format('Y-m-d'),
            'status'                      => $c->status,
            'submitted_at'                => $c->submitted_at?->toIso8601String(),
            'student'                     => $c->user ? ['id' => $c->user->id, 'name' => $c->user->name, 'email' => $c->user->email] : null,
            'versions'      => $c->versions->map(fn($v) => [
                'id'          => $v->id,
                'version'     => $v->version,
                'made_by'     => $v->made_by,
                'reviewed_by' => $v->reviewed_by,
                'approved_by' => $v->approved_by,
                'date'        => $v->date->format('Y-m-d'),
                'reason'      => $v->reason,
            ])->values(),
            'objectives'    => $c->objectives->map(fn($o) => [
                'id'               => $o->id,
                'concept'          => $o->concept,
                'objective'        => $o->objective,
                'success_criteria' => $o->success_criteria,
            ])->values(),
            'phases'        => $c->phases->map(fn ($p) => [
                'id'                => $p->id,
                'title'             => $p->title,
                'description'       => $p->description,
                'startDate'         => $p->start_date->format('Y-m-d'),
                'endDate'           => $p->end_date->format('Y-m-d'),
                'responsiblesCount' => $p->responsibles_count,
                'status'            => $p->status,
                'progress'          => $p->progress,
                'deliverables'      => $p->deliverables->map(fn ($d) => [
                    'id'          => $d->id,
                    'name'        => $d->name,
                    'responsible' => $d->responsible,
                    'dueDate'     => $d->due_date->format('Y-m-d'),
                    'priority'    => $d->priority,
                    'status'      => $d->status,
                ])->values(),
            ])->values(),
            'milestones'    => $c->milestones->map(fn($m) => [
                'id'             => $m->id,
                'name'           => $m->name,
                'scheduled_date' => $m->scheduled_date->format('Y-m-d'),
            ])->values(),
            'organizations' => $c->organizations->map(fn($o) => [
                'id'            => $o->id,
                'name_or_group' => $o->name_or_group,
                'role'          => $o->role,
            ])->values(),
            'risks'         => $c->risks->map(fn($r) => [
                'id'          => $r->id,
                'type'        => $r->type,
                'description' => $r->description,
            ])->values(),
            'grade' => $c->grade ? [
                'id'                      => $c->grade->id,
                'score'                   => $c->grade->score,
                'general_feedback'        => $c->grade->general_feedback,
                'feedback_identification' => $c->grade->feedback_identification,
                'feedback_versions'       => $c->grade->feedback_versions,
                'feedback_description'    => $c->grade->feedback_description,
                'feedback_product'        => $c->grade->feedback_product,
                'feedback_requirements'   => $c->grade->feedback_requirements,
                'feedback_objectives'     => $c->grade->feedback_objectives,
                'feedback_pm'             => $c->grade->feedback_pm,
                'feedback_milestones'     => $c->grade->feedback_milestones,
                'feedback_organizations'  => $c->grade->feedback_organizations,
                'feedback_risks'          => $c->grade->feedback_risks,
                'feedback_budget'         => $c->grade->feedback_budget,
                'graded_at'               => $c->grade->graded_at?->toIso8601String(),
                'professor'               => $c->grade->professor ? ['id' => $c->grade->professor->id, 'name' => $c->grade->professor->name] : null,
            ] : null,
        ];
    }
}
