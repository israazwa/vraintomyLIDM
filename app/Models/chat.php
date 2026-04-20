<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';

    protected $fillable = [
        'user_id',
        'sekolah_id',
        'content',
        'attachment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }

    /**
     * Accessor & Mutator untuk field content dengan Sodium
     */
    // protected function content(): Attribute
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
    //                 "chat:v1", // tambahan data untuk integritas
    //                 $nonce,
    //                 $key
    //             );
    //         },
    //         set: function ($value) {
    //             if (!$value)
    //                 return null;

    //             $key = hex2bin(env('SODIUM_KEY'));
    //             if (!$key || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
    //                 throw new \Exception("Invalid CHAT_ENC_KEY length");
    //             }

    //             $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
    //             $cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
    //                 $value,
    //                 "chat:v1",
    //                 $nonce,
    //                 $key
    //             );

    //             return base64_encode($nonce . $cipher);
    //         }
    //     );
    // }
}