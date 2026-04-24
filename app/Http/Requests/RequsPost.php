<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequsPost extends FormRequest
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
            //
            'title' => 'required|min:3|max:255|unique:posts',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',


        ];
    }
    public function messages()
    {
        return [
            'title.required' => 'عنوان المقال مطلوب',
            'title.min' => 'العنوان يجب أن لا يقل عن 3 حروف',
            'title.max' => 'العنوان يجب أن لا يزيد عن 255 حرف',
            'title.unique' => 'هذا العنوان موجود مسبقاً',
            'body.required' => 'محتوى المقال مطلوب',
            'body.min' => 'المحتوى يجب أن لا يقل عن 10 أحرف',

        ];
    }
}
