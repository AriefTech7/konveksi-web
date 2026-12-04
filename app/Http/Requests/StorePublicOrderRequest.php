<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_customer' => ['required', 'string', 'max:255'],
            'nomor_whatsapp' => ['required', 'string', 'regex:/^(?:\+?62|0)8[0-9]{7,12}$/'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'kota' => ['nullable', 'string', 'max:255'],
            'katalog_id' => ['required', 'integer', Rule::exists('katalog', 'katalog_id')],
            'bahan_id' => ['nullable', 'integer', Rule::exists('katalog_bahan', 'bahan_id')],
            'jumlah_pesanan' => ['required', 'integer', 'min:1', 'max:1000000'],
            'ukuran_detail' => ['nullable', 'string', 'max:5000'],
            'teknik_custom' => ['nullable', 'string', 'max:255'],
            'deskripsi_kebutuhan' => ['nullable', 'string', 'max:5000'],
            'deadline_kebutuhan' => ['nullable', 'date', 'after_or_equal:today'],
            'file_desain' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'extensions:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ];
    }
}
