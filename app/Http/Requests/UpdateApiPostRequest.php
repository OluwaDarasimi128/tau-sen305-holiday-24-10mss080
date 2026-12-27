<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApiPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $post instanceof Post && $this->user('api')?->can('update', $post) === true;
    }

    public function rules(): array
    {
        // PUT requires a complete representation; PATCH accepts partial updates.
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'category_id' => [$presence, 'required', 'integer', 'exists:categories,id'],
            'title' => [$presence, 'required', 'string', 'max:180'],
            'body' => [$presence, 'required', 'string', 'max:30000'],
            'status' => [$presence, 'required', Rule::in(['draft', 'published'])],
        ];
    }
}
