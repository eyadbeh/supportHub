<?php

namespace App\Http\Requests\Ticket;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy handles it
    }

    public function rules(): array
    {
        return [
            'department_id' => ['sometimes', 'exists:departments,id'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'status_id' => ['sometimes', 'exists:statuses,id'],
            'assigned_to' => ['sometimes', 'nullable', 'integer', $this->mustBeAnAgent(...)],
            'priority' => ['sometimes', 'in:Low,Medium,High,Critical'],
        ];
    }

    private function mustBeAnAgent(string $attribute, mixed $value, Closure $fail): void
    {
        $user = User::find($value);

        if (! $user?->hasAnyRole(['Support', 'Admin'])) {
            $fail('Tickets can only be assigned to a support agent or an admin.');
        }
    }
}
