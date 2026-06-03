<?php

namespace Tests\Feature;

use App\Models\ProjectCharter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProjectCharterTest extends TestCase
{
    use RefreshDatabase;

    private function samplePhases(): array
    {
        return [
            [
                'title'             => 'Fase 1: Planificación',
                'description'       => 'Definición de alcance y plan maestro del proyecto charter.',
                'startDate'         => '2024-09-01',
                'endDate'           => '2024-09-30',
                'responsiblesCount' => 2,
                'status'            => 'in-progress',
                'progress'          => 50,
                'deliverables'      => [
                    [
                        'name'        => 'Acta de constitución',
                        'responsible' => 'Kevin Hernández',
                        'dueDate'     => '2024-09-15',
                        'priority'    => 'alta',
                        'status'      => 'en-revision',
                    ],
                ],
            ],
        ];
    }

    private function charterPayload(array $overrides = []): array
    {
        return array_merge([
            'projectName'    => 'ChatBot Asistente USB',
            'projectAcronym' => 'CB USB',
            'versions' => [[
                'version'    => '0.1',
                'madeBy'     => 'WC',
                'reviewedBy' => 'KH',
                'approvedBy' => 'AP',
                'date'       => '2024-08-30',
                'reason'     => 'Versión original',
            ]],
            'generalDescription'       => str_repeat('Descripción general del proyecto. ', 5),
            'location'                 => 'Bogotá D.C.',
            'duration'                 => '4 meses',
            'productDefinition'        => str_repeat('El producto consiste en un chatbot. ', 5),
            'solutionArchitecture'     => str_repeat('La arquitectura usa React y Laravel. ', 3),
            'projectPhases'            => str_repeat('Fase 1: Planificación. Fase 2: Desarrollo. ', 3),
            'phases'                   => $this->samplePhases(),
            'sponsorRequirements'      => 'Cumplir con todos los requisitos del sponsor.',
            'clientRequirements'       => 'El cliente requiere reportes mensuales.',
            'functionalRequirements'   => str_repeat('El sistema debe permitir el acceso. ', 3),
            'nonFunctionalRequirements'=> str_repeat('Disponibilidad 24/7 con 99.9% uptime. ', 3),
            'qualityRequirements'      => str_repeat('Las respuestas deben ser precisas. ', 3),
            'objectives' => [
                ['concept' => 'alcance', 'objective' => 'Completar todos los entregables acordados.', 'successCriteria' => 'Aprobación del cliente de todos los entregables.'],
                ['concept' => 'tiempo',  'objective' => 'Finalizar en el plazo de 4 meses.',          'successCriteria' => 'Entrega final antes del 31 de diciembre.'],
                ['concept' => 'costo',   'objective' => 'No exceder el presupuesto aprobado.',         'successCriteria' => 'Gasto total <= $33.000.000 COP.'],
            ],
            'pmName'       => 'Wilson Castro',
            'pmReportsTo'  => 'Miguel Ángel Pérez',
            'pmAuthority'  => 'Exigir el cumplimiento de los entregables del proyecto.',
            'pmSupervises' => 'Kevin Hernández, Antuan Peñaranda',
            'milestones' => [
                ['name' => 'Inicio del Proyecto', 'scheduledDate' => '2024-09-01'],
                ['name' => 'Entrega Final',        'scheduledDate' => '2024-12-31'],
            ],
            'organizations' => [
                ['nameOrGroup' => 'Ingeniería de Sistemas USB', 'role' => 'Proporcionar infraestructura tecnológica.'],
            ],
            'risks' => [
                ['type' => 'amenaza',     'description' => 'Falta de disponibilidad del equipo durante fechas de exámenes.'],
                ['type' => 'oportunidad', 'description' => 'La universidad puede adoptar el sistema en otras facultades.'],
            ],
            'totalBudget'     => '$33.157.461 COP',
            'sponsorName'     => 'Johel Rodríguez',
            'sponsorCompany'  => 'Universidad Simón Bolívar',
            'sponsorPosition' => 'Director Ingeniería de Sistemas',
            'sponsorDate'     => '2024-08-30',
        ], $overrides);
    }

    public function test_student_can_submit_charter(): void
    {
        Notification::fake();

        $student   = User::factory()->create(['role' => 'student']);
        $professor = User::factory()->create(['role' => 'professor']);
        $token     = $student->createToken('t')->plainTextToken;

        $response = $this->withToken($token)
            ->postJson('/api/charters', $this->charterPayload());

        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'submitted')
            ->assertJsonPath('data.project_name', 'ChatBot Asistente USB');

        $this->assertDatabaseHas('project_charters', [
            'user_id'      => $student->id,
            'project_name' => 'ChatBot Asistente USB',
            'status'       => 'submitted',
        ]);

        $this->assertDatabaseCount('charter_phases', 1);
        $this->assertDatabaseCount('charter_phase_deliverables', 1);
        $this->assertDatabaseHas('charter_phases', [
            'title'  => 'Fase 1: Planificación',
            'status' => 'in-progress',
        ]);
    }

    public function test_show_charter_returns_structured_phases(): void
    {
        Notification::fake();

        $student   = User::factory()->create(['role' => 'student']);
        User::factory()->create(['role' => 'professor']);
        $token     = $student->createToken('t')->plainTextToken;

        $create = $this->withToken($token)
            ->postJson('/api/charters', $this->charterPayload());

        $charterId = $create->json('data.id');

        $this->withToken($token)
            ->getJson("/api/charters/{$charterId}")
            ->assertOk()
            ->assertJsonPath('data.phases.0.title', 'Fase 1: Planificación')
            ->assertJsonPath('data.phases.0.deliverables.0.name', 'Acta de constitución');
    }

    public function test_professor_cannot_submit_charter(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);
        $token     = $professor->createToken('t')->plainTextToken;

        $response = $this->withToken($token)
            ->postJson('/api/charters', $this->charterPayload());

        $response->assertStatus(403);
    }

    public function test_student_can_only_see_own_charters(): void
    {
        $student1 = User::factory()->create(['role' => 'student']);
        $student2 = User::factory()->create(['role' => 'student']);

        ProjectCharter::factory()->create(['user_id' => $student1->id, 'status' => 'submitted']);
        ProjectCharter::factory()->create(['user_id' => $student2->id, 'status' => 'submitted']);

        $token    = $student1->createToken('t')->plainTextToken;
        $response = $this->withToken($token)->getJson('/api/charters');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_professor_can_see_all_submitted_charters(): void
    {
        $student1  = User::factory()->create(['role' => 'student']);
        $student2  = User::factory()->create(['role' => 'student']);
        $professor = User::factory()->create(['role' => 'professor']);

        ProjectCharter::factory()->create(['user_id' => $student1->id, 'status' => 'submitted']);
        ProjectCharter::factory()->create(['user_id' => $student2->id, 'status' => 'submitted']);

        $token    = $professor->createToken('t')->plainTextToken;
        $response = $this->withToken($token)->getJson('/api/charters');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_professor_can_grade_a_charter(): void
    {
        Notification::fake();

        $student   = User::factory()->create(['role' => 'student']);
        $professor = User::factory()->create(['role' => 'professor']);
        $charter   = ProjectCharter::factory()->create(['user_id' => $student->id, 'status' => 'submitted']);
        $token     = $professor->createToken('t')->plainTextToken;

        $response = $this->withToken($token)->postJson("/api/charters/{$charter->id}/grade", [
            'score'            => 4.5,
            'general_feedback' => 'Excelente trabajo en general. La documentación es clara y completa.',
            'feedback_product' => 'La definición del producto podría ser más detallada.',
        ]);

        $response->assertOk()->assertJsonPath('data.score', '4.5');

        $this->assertDatabaseHas('project_charters', [
            'id'     => $charter->id,
            'status' => 'graded',
        ]);
    }

    public function test_student_cannot_grade_a_charter(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $charter = ProjectCharter::factory()->create(['user_id' => $student->id, 'status' => 'submitted']);
        $token   = $student->createToken('t')->plainTextToken;

        $response = $this->withToken($token)->postJson("/api/charters/{$charter->id}/grade", [
            'score'            => 5.0,
            'general_feedback' => 'Me pongo 5.',
        ]);

        $response->assertStatus(403);
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $response = $this->getJson('/api/charters');
        $response->assertStatus(401);
    }
}
