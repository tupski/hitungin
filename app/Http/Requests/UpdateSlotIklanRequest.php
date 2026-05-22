<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSlotIklanRequest extends FormRequest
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
            'nama' => ['required', 'string', 'max:100'],
            'posisi' => ['required', 'string', 'in:header,sidebar,dalam_artikel,bawah_hasil,footer'],
            'kode' => ['required', 'string'],
            'aktif' => ['required', 'boolean'],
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
            'nama.required' => 'Nama slot iklan wajib diisi.',
            'nama.max' => 'Nama slot iklan maksimal 100 karakter.',
            'posisi.required' => 'Posisi wajib dipilih.',
            'posisi.in' => 'Posisi harus salah satu dari: header, sidebar, dalam_artikel, bawah_hasil, footer.',
            'kode.required' => 'Kode iklan wajib diisi.',
            'aktif.required' => 'Status aktif wajib diisi.',
            'aktif.boolean' => 'Status aktif harus berupa boolean.',
        ];
    }
}
