<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Image is required when creating, optional when editing (keeps the current one).
        $imageRule = $this->route('banner') ? 'nullable' : 'required';

        return [
            'title' => ['nullable', 'string', 'max:255'],
            'image' => [$imageRule, 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            // A site path ("/certificates/aws") or a full http(s) URL.
            'link' => ['nullable', 'string', 'max:500', 'regex:#^(/|https?://)#i'],
            'status' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Please upload a banner image.',
            'image.max' => 'The banner image must not be larger than 4 MB.',
            'link.regex' => 'The link must start with / (a page on this site) or http:// / https://.',
        ];
    }
}
