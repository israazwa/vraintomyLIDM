<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_approved', 'kode_unik', 'sekolah_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function Sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'sekolah_id', 'id');
    }
    public function isSuperadmin()
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    public function isSiswa()
    {
        return $this->role === 'siswa';
    }

    // protected function name(): Attribute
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
    //                 "name:v1",
    //                 $nonce,
    //                 $key
    //             );
    //         },
    //         set: function ($value) {
    //             if (!$value)
    //                 return null;

    //             $key = hex2bin(env('SODIUM_KEY'));
    //             if (!$key || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
    //                 throw new \Exception("Invalid NAME_ENC_KEY length");
    //             }

    //             $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
    //             $cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
    //                 $value,
    //                 "name:v1",
    //                 $nonce,
    //                 $key
    //             );

    //             return base64_encode($nonce . $cipher);
    //         }
    //     );
    // }


}
