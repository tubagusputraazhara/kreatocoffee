<?php

namespace App\Actions;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ScanKtpWithGemini
{
    public static function extract(string $imagePath): array
    {
        try {
            if (! file_exists($imagePath)) {
                Log::warning('KTP image not found', ['path' => $imagePath]);

                return [];
            }

            $apiKey = config('services.gemini.api_key');

            if (empty($apiKey)) {
                Log::warning('GEMINI_API_KEY belum diatur, scan KTP dilewati.');

                return [];
            }

            $imageData = base64_encode(file_get_contents($imagePath));
            $mimeType  = mime_content_type($imagePath) ?: 'image/jpeg';

            $prompt = <<<'PROMPT'
Kamu adalah OCR untuk KTP Indonesia.

Ekstrak data berikut dari gambar KTP ini.

Kembalikan HANYA JSON valid tanpa markdown dan tanpa penjelasan, dengan struktur:

{
  "nik": "",
  "nama": "",
  "tanggal_lahir": "YYYY-MM-DD",
  "jenis_kelamin": "",
  "alamat": ""
}

ATURAN PENTING:
- nik berisi 16 digit angka NIK sesuai KTP.
- jenis_kelamin hanya boleh berisi "Laki-laki" atau "Perempuan"
  (jangan gunakan: Pria, Wanita, Laki laki, Laki-Laki, perempuan).
- tanggal_lahir harus format YYYY-MM-DD.
- alamat berupa alamat lengkap pada KTP (jalan, RT/RW, kelurahan, kecamatan).

Jika data tidak ditemukan, isi dengan string kosong.
PROMPT;

            $model = config('services.gemini.model');

            // API key lewat header, bukan query string, agar tidak tercatat di log
            $response = Http::timeout(60)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'contents' => [[
                        'parts' => [
                            ['inline_data' => ['mime_type' => $mimeType, 'data' => $imageData]],
                            ['text' => $prompt],
                        ],
                    ]],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if ($response->failed()) {
                Log::error('Gemini OCR failed', ['status' => $response->status()]);

                return [];
            }

            $text = $response->json('candidates.0.content.parts.0.text');

            if (! $text) {
                return [];
            }

            $text = trim(preg_replace('/```(json)?/i', '', $text));
            $data = json_decode($text, true);

            if (! is_array($data)) {
                Log::error('Invalid JSON from Gemini OCR', ['json_error' => json_last_error_msg()]);

                return [];
            }

            $jenisKelamin = strtolower(trim($data['jenis_kelamin'] ?? ''));

            $jenisKelamin = match (true) {
                str_contains($jenisKelamin, 'laki') || str_contains($jenisKelamin, 'pria')        => 'Laki-laki',
                str_contains($jenisKelamin, 'perempuan') || str_contains($jenisKelamin, 'wanita') => 'Perempuan',
                default                                                                          => '',
            };

            $tanggalLahir = trim($data['tanggal_lahir'] ?? '');
            if ($tanggalLahir !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalLahir)) {
                $tanggalLahir = '';
            }

            return [
                'nik'           => preg_replace('/\D/', '', (string) ($data['nik'] ?? '')),
                'nama'          => trim($data['nama'] ?? ''),
                'tanggal_lahir' => $tanggalLahir,
                'jenis_kelamin' => $jenisKelamin,
                'alamat'        => trim($data['alamat'] ?? ''),
            ];
        } catch (\Throwable $e) {
            Log::error('Gemini OCR Exception', ['message' => $e->getMessage()]);

            return [];
        }
    }
}
