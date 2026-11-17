<?php

namespace App\Http\Requests\Tech;

use App\Models\WorkOrder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlockWorkOrderRequest extends FormRequest
{
    /** Crews may only touch work orders for their own unit. */
    public function authorize(): bool
    {
        $workOrder = $this->route('workOrder');

        return $workOrder instanceof WorkOrder && $workOrder->unit === $this->user()?->unit;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'block_reason' => ['required', Rule::in(array_keys(WorkOrder::BLOCK_REASONS))],
            'block_note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
