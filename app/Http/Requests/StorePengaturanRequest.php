<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePengaturanRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:100'],
            'site_description' => ['required', 'string', 'max:500'],
            'default_meta_title' => ['required', 'string', 'max:60'],
            'default_meta_description' => ['required', 'string', 'max:160'],
            'google_analytics_id' => ['nullable', 'string', 'max:50'],
            'google_adsense_id' => ['nullable', 'string', 'max:50'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'site_name.required' => 'Nama situs wajib diisi.',
            'site_name.max' => 'Nama situs maksimal 100 karakter.',
            'site_description.required' => 'Deskripsi situs wajib diisi.',
            'site_description.max' => 'Deskripsi situs maksimal 500 karakter.',
            'default_meta_title.required' => 'Meta title default wajib diisi.',
            'default_meta_title.max' => 'Meta title default maksimal 60 karakter.',
            'default_meta_description.required' => 'Meta description default wajib diisi.',
            'default_meta_description.max' => 'Meta description default maksimal 160 karakter.',
            'google_analytics_id.max' => 'Google Analytics ID maksimal 50 karakter.',
            'google_adsense_id.max' => 'Google AdSense ID maksimal 50 karakter.',
            'facebook_url.url' => 'URL Facebook harus berupa URL yang valid.',
            'facebook_url.max' => 'URL Facebook maksimal 255 karakter.',
            'twitter_url.url' => 'URL Twitter harus berupa URL yang valid.',
            'twitter_url.max' => 'URL Twitter maksimal 255 karakter.',
            'instagram_url.url' => 'URL Instagram harus berupa URL yang valid.',
            'instagram_url.max' => 'URL Instagram maksimal 255 karakter.',
        ];
    }
}
