<?php

namespace App\Http\Requests\Charter;

use Illuminate\Foundation\Http\FormRequest;

class StoreCharterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'projectName' => ['required', 'string'],
            'projectAcronym' => ['required', 'string'],

            'versions' => ['required', 'array'],
            'generalDescription' => ['required', 'string'],
            'location' => ['required', 'string'],
            'duration' => ['required', 'string'],
            'productDefinition' => ['required', 'string'],
            'solutionArchitecture' => ['required', 'string'],
            'projectPhases' => ['required', 'string', 'min:30'],
            'phases' => ['required', 'array', 'min:1'],
            'phases.*.title' => ['required', 'string', 'min:3'],
            'phases.*.description' => ['required', 'string', 'min:10'],
            'phases.*.startDate' => ['required', 'date'],
            'phases.*.endDate' => ['required', 'date'],
            'phases.*.responsiblesCount' => ['required', 'integer', 'min:1'],
            'phases.*.status' => ['required', 'in:pending,in-progress,completed,delayed'],
            'phases.*.progress' => ['required', 'integer', 'min:0', 'max:100'],
            'phases.*.deliverables' => ['required', 'array', 'min:1'],
            'phases.*.deliverables.*.name' => ['required', 'string', 'min:1'],
            'phases.*.deliverables.*.responsible' => ['required', 'string', 'min:1'],
            'phases.*.deliverables.*.dueDate' => ['required', 'date'],
            'phases.*.deliverables.*.priority' => ['required', 'in:alta,media,baja,critica'],
            'phases.*.deliverables.*.status' => ['required', 'in:pendiente,en-revision,entregado,finalizado'],
            'sponsorRequirements' => ['required', 'string'],
            'clientRequirements' => ['required', 'string'],
            'functionalRequirements' => ['required', 'string'],
            'nonFunctionalRequirements' => ['required', 'string'],
            'qualityRequirements' => ['required', 'string'],

            'objectives' => ['required', 'array'],

            'pmName' => ['required', 'string'],
            'pmReportsTo' => ['required', 'string'],
            'pmAuthority' => ['required', 'string'],
            'pmSupervises' => ['required', 'string'],

            'milestones' => ['required', 'array'],
            'organizations' => ['required', 'array'],
            'risks' => ['required', 'array'],

            'totalBudget' => ['required', 'string'],

            'sponsorName' => ['required', 'string'],
            'sponsorCompany' => ['required', 'string'],
            'sponsorPosition' => ['required', 'string'],
            'sponsorDate' => ['required', 'date'],
        ];
    }
}