<?php

namespace App\Http\Requests;

use App\Services\Ai\AiServiceException;
use App\Services\Ai\RandomForestClient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePredictionRequest extends FormRequest
{
    /** Spesifikasi varian hasil pencocokan dengan katalog (nama kanonis, RAM, dll.). */
    private ?array $spec = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:120'],
            'storage_gb' => ['required', 'integer', 'min:1', 'max:4096'],
            'service_life_months' => ['required', 'integer', 'between:0,240'],
            'battery_health' => ['nullable', 'integer', 'between:1,100'],
            'has_warranty' => ['required', 'in:ya,tidak'],
            'has_box' => ['required', 'in:ya,tidak'],
            'has_accessories' => ['required', 'in:ya,tidak'],
            'photos' => ['required', 'array', 'min:1', 'max:6'],
            'photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sides' => ['required', 'array'],
            'sides.*' => ['in:front,back,other'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'between' => ':attribute harus antara :min dan :max.',
            'in' => ':attribute tidak valid.',
            'photos.required' => 'Unggah minimal 1 foto layar depan.',
            'photos.max' => 'Maksimal 6 foto.',
            'photos.*.image' => 'Berkas harus berupa gambar.',
            'photos.*.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
            'photos.*.uploaded' => 'Foto gagal diunggah. Ukuran total melebihi batas server.',
        ];
    }

    public function attributes(): array
    {
        return [
            'brand' => 'Merek',
            'model' => 'Model',
            'storage_gb' => 'Memori internal',
            'service_life_months' => 'Lama pemakaian',
            'battery_health' => 'Battery health',
            'has_warranty' => 'Garansi',
            'has_box' => 'Kelengkapan kotak',
            'has_accessories' => 'Aksesoris bawaan',
            'photos' => 'Foto',
            'sides' => 'Data sisi foto',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            // 1) Varian harus ada di katalog Random Forest; RAM diambil dari katalog, bukan dari form.
            try {
                $this->spec = app(RandomForestClient::class)->findSpec(
                    $this->input('brand'),
                    $this->input('model'),
                    (int) $this->input('storage_gb'),
                );
            } catch (AiServiceException $e) {
                $v->errors()->add('model', 'Layanan prediksi sedang tidak tersedia. Coba lagi sesaat lagi.');

                return;
            }
            if ($this->spec === null) {
                $v->errors()->add('model', 'Kombinasi merek, model, dan memori internal tidak dikenal.');

                return;
            }

            // 2) Satu "side" per foto, dan minimal satu foto layar depan.
            $sides = array_values($this->input('sides', []));
            if (count($sides) !== count($this->file('photos', []))) {
                $v->errors()->add('photos', 'Data foto tidak lengkap. Muat ulang halaman dan coba lagi.');

                return;
            }
            if (! in_array('front', $sides, true)) {
                $v->errors()->add('photos', 'Tandai minimal satu foto sebagai "Layar depan".');
            }
        });
    }

    /** Spesifikasi varian hasil validasi (hanya terisi setelah validasi lolos). */
    public function resolvedSpec(): array
    {
        return $this->spec ?? [];
    }
}