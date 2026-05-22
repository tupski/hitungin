<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKalkulatorRequest extends FormRequest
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
        $kalkulatorId = $this->route('kalkulator');

        return [
            'kategori_id' => ['required', 'integer', 'exists:kategori_kalkulator,id'],
            'nama' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9-]+$/', 'unique:kalkulator,slug,' . $kalkulatorId],
            'deskripsi_singkat' => ['required', 'string', 'max:300'],
            'deskripsi' => ['required', 'string'],
            'schema_input' => ['required', 'json'],
            'meta_title' => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'unggulan' => ['required', 'boolean'],
            'aktif' => ['required', 'boolean'],
            'urutan' => ['required', 'integer', 'min:0'],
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
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'nama.required' => 'Nama kalkulator wajib diisi.',
            'nama.max' => 'Nama kalkulator maksimal 150 karakter.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug sudah digunakan.',
            'deskripsi_singkat.required' => 'Deskripsi singkat wajib diisi.',
            'deskripsi_singkat.max' => 'Deskripsi singkat maksimal 300 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'schema_input.required' => 'Schema input wajib diisi.',
            'schema_input.json' => 'Schema input harus berupa JSON yang valid.',
            'meta_title.max' => 'Meta title maksimal 60 karakter.',
            'meta_description.max' => 'Meta description maksimal 160 karakter.',
            'unggulan.required' => 'Status unggulan wajib diisi.',
            'unggulan.boolean' => 'Status unggulan harus berupa boolean.',
            'aktif.required' => 'Status aktif wajib diisi.',
            'aktif.boolean' => 'Status aktif harus berupa boolean.',
            'urutan.required' => 'Urutan wajib diisi.',
            'urutan.integer' => 'Urutan harus berupa angka.',
            'urutan.min' => 'Urutan minimal 0.',
        ];
    }
}
