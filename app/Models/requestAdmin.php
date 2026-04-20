<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class requestAdmin extends Model
{
    use HasFactory;
    //
    protected $table = 'admin_requests';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'nama_guru',
        'nip_nik',
        'email',
        'sekolah',
        'status_permintaan',
        'persetujuan_superadmin',
        'persetujuan_sekolah',
        'catatan',
    ];

    /**
     * Scope untuk filter status permintaan
     */
    public function scopeMenunggu($query)
    {
        return $query->where('status_permintaan', 'menunggu');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_permintaan', 'disetujui');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status_permintaan', 'ditolak');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sekolah()
    {
        return $this->hasOne(Sekolah::class, 'admin_id', 'id');
    }

    // protected function namaGuru(): Attribute
    // {
    //     return Attribute::make(
    //         get: function ($value) {
    //             if (!$value)
    //                 return null;

    //             $key = hex2bin(env('SODIUM_KEY'));
    //             if (!$key || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
    //                 return null; // key tidak valid
    //             }

    //             $nonceCipher = base64_decode($value, true);
    //             if (!$nonceCipher)
    //                 return null;

    //             if (strlen($nonceCipher) < SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES) {
    //                 return null; // data tidak valid
    //             }

    //             $nonce = substr($nonceCipher, 0, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
    //             $cipher = substr($nonceCipher, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);

    //             return sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
    //                 $cipher,
    //                 "nama_guru:v1", // tambahan data untuk integritas
    //                 $nonce,
    //                 $key
    //             );
    //         },
    //         set: function ($value) {
    //             if (!$value)
    //                 return null;

    //             $key = hex2bin(env('SODIUM_KEY'));
    //             if (!$key || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
    //                 throw new \Exception("Invalid SODIUM_KEY length");
    //             }

    //             $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
    //             $cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
    //                 $value,
    //                 "nama_guru:v1",
    //                 $nonce,
    //                 $key
    //             );

    //             return base64_encode($nonce . $cipher);
    //         }
    //     );
    // }


}
