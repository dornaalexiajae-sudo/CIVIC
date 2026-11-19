<?php

namespace App\Http\Requests\Tech;

use App\Models\WorkOrder;
use Illuminate\Foundation\Http\FormRequest;

class SubmitProofRequest extends FormRequest
{
    /** Crews may only touch work orders for their own unit. */
    public function authorize(): bool
    {
        $workOrder = $this->route('workOrder');

        return $workOrder instanceof WorkOrder && $workOrder->unit === $this->user()?->unit;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'proof_photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'action_taken' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'proof_photo.required' => 'Add an after-repair photo before submitting.',
            'proof_photo.max' => 'The photo must be 10 MB or smaller.',
        ];
    }
}
