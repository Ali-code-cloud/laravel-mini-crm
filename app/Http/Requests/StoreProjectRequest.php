<?php

namespace App\Http\Requests;

use App\Enum\ProjectStatusEnum;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => ['required', Rule::enum(ProjectStatusEnum::class)],
            'deadline_at' => 'required|date',
            'user_id' => ['required', Rule::exists(User::class, 'id')],
            'client_id' => ['required', Rule::exists(Client::class, 'id')],
        ];
    }
}
