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
            'projectPhases' => ['required', 'string'],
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