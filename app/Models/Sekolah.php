<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Sekolah extends Model
{
    use HasFactory;

    protected $fillable = ['nama_sekolah', 'alamat', 'admin_id', 'kode_unik'];

    public function requestAdmin()
    {
        return $this->belongsTo(RequestAdmin::class, 'admin_id', 'id');
    }

    public function siswas()
    {
        return $this->hasMany(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'sekolah_id');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'sekolah_id');
    }

    public function hasilTests()
    {
        return $this->hasMany(HasilTest::class, 'sekolah_id');
    }

    public function admins()
    {
        return $this->hasMany(User::class, 'sekolah_id')
            ->where('role', 'admin');
    }

    /**
     * Accessor & Mutator untuk field nama_sekolah dengan Sodium
     */
    // protected function namaSekolah(): Attribute
    // {
    //     return Attribute::make(
    //         get: function ($value) {
    //             if (!$value)
    //                 return null;

    //             $key = hex2bin(env('SODIUM_KEY'));
    //             if (!$key || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
    //                 return null;
    //             }

    //             $nonceCipher = base64_decode($value, true);
    //             if (!$nonceCipher)
    //                 return null;

    //             if (strlen($nonceCipher) < SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES) {
    //                 return null;
    //             }

    //             $nonce = substr($nonceCipher, 0, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
    //             $cipher = substr($nonceCipher, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);

    //             return sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
    //                 $cipher,
    //                 "sekolah:v1", // tambahan data untuk integritas
    //                 $nonce,
    //                 $key
    //             );
    //         },
    //         set: function ($value) {
    //             if (!$value)
    //                 return null;

    //             $key = hex2bin(env('SODIUM_KEY'));
    //             if (!$key || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
    //                 throw new \Exception("Invalid SEKOLAH_ENC_KEY length");
    //             }

    //             $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
    //             $cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
    //                 $value,
    //                 "sekolah:v1",
    //                 $nonce,
    //                 $key
    //             );

    //             return base64_encode($nonce . $cipher);
    //         }
    //     );
    // }
}