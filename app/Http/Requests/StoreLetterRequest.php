<?php

namespace App\Http\Requests;

use App\Models\LetterRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = (string) $this->input('letter_type');

        $base = [
            'letter_type' => ['required', Rule::in(array_keys(LetterRequest::TYPES))],
            'department_id' => ['required', Rule::exists('departments', 'id')->where('is_active', true)],
            'applicant_name' => 'required|string|max:150',
            'applicant_phone' => 'required|string|max:30',
            'applicant_email' => 'nullable|email|max:190',
            'website' => 'nullable|max:0', // honeypot anti-spam
        ];

        return match ($type) {
            'skck' => $base + [
                'nama_pemohon' => 'required|string|max:150',
                'nik_pemohon' => ['required', 'string', 'regex:/^\d{16}$/'],
                'tempat_tanggal_lahir' => 'required|string|max:150',
                'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
                'agama' => ['required', Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Kepercayaan Terhadap Tuhan YME'])],
                'pekerjaan' => 'required|string|max:120',
                'alamat_lengkap' => 'required|string|max:400',
                'nama_polsek' => 'required|string|max:120',
                'wilayah_polsek' => 'required|string|max:120',
            ],
            'nikah' => $base + [
                'jumlah_lampiran' => 'required|string|max:50',
                'nama_calon_suami' => 'required|string|max:150',
                'nik_calon_suami' => ['required', 'string', 'regex:/^\d{16}$/'],
                'ttl_calon_suami' => 'required|string|max:150',
                'alamat_calon_suami' => 'required|string|max:400',
                'nama_calon_istri' => 'required|string|max:150',
                'nik_calon_istri' => ['required', 'string', 'regex:/^\d{16}$/'],
                'ttl_calon_istri' => 'required|string|max:150',
                'alamat_calon_istri' => 'required|string|max:400',
                'tanggal_rencana_akad' => 'required|string|max:100',
                'tempat_akad' => 'required|string|max:255',
            ],
            'kk' => $base + [
                'jumlah_lampiran' => 'required|string|max:50',
                'nama_kepala_keluarga' => 'required|string|max:150',
                'nik_kepala_keluarga' => ['required', 'string', 'regex:/^\d{16}$/'],
                'nomor_kk_lama' => ['required', 'string', 'regex:/^\d{16}$/'],
                'alamat_lengkap' => 'required|string|max:400',
                'jenis_permohonan_kk' => 'required|string|max:150',
                'keterangan_permohonan' => 'required|string|max:500',
            ],
            default => $base,
        };
    }

    public function messages(): array
    {
        return [
            'nik_pemohon.regex' => 'NIK pemohon harus tepat 16 digit angka.',
            'nik_calon_suami.regex' => 'NIK calon suami harus tepat 16 digit angka.',
            'nik_calon_istri.regex' => 'NIK calon istri harus tepat 16 digit angka.',
            'nik_kepala_keluarga.regex' => 'NIK kepala keluarga harus tepat 16 digit angka.',
            'nomor_kk_lama.regex' => 'Nomor KK saat ini harus tepat 16 digit angka.',
        ];
    }

    public function formPayload(): array
    {
        $type = (string) $this->input('letter_type');
        $keys = match ($type) {
            'skck' => [
                'nama_pemohon', 'nik_pemohon', 'tempat_tanggal_lahir', 'jenis_kelamin',
                'agama', 'pekerjaan', 'alamat_lengkap', 'nama_polsek', 'wilayah_polsek',
            ],
            'nikah' => [
                'nama_calon_suami', 'nik_calon_suami', 'ttl_calon_suami', 'alamat_calon_suami',
                'nama_calon_istri', 'nik_calon_istri', 'ttl_calon_istri', 'alamat_calon_istri',
                'tanggal_rencana_akad', 'tempat_akad',
            ],
            'kk' => [
                'nama_kepala_keluarga', 'nik_kepala_keluarga', 'nomor_kk_lama',
                'alamat_lengkap', 'jenis_permohonan_kk', 'keterangan_permohonan',
            ],
            default => [],
        };

        return [
            'letter_type' => $type,
            'department_id' => (int) $this->input('department_id'),
            'applicant_name' => (string) $this->input('applicant_name'),
            'applicant_phone' => (string) $this->input('applicant_phone'),
            'applicant_email' => $this->input('applicant_email'),
            'jumlah_lampiran' => $type === 'skck' ? '-' : (string) $this->input('jumlah_lampiran', '1 berkas'),
            'form_data' => $this->only($keys),
        ];
    }
}
