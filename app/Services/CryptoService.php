<?php

namespace App\Services;

class CryptoService
{
    // ===== هاش باستخدام Argon2id =====
    public function hash(string $text): string
    {
        return password_hash($text, PASSWORD_ARGON2ID, [
            'memory_cost' => 1 << 12,
            'time_cost' => 4,
            'threads' => 2,
        ]);
    }

    // ===== التحقق من الهاش =====
    public function verifyHash(string $text, string $hash): bool
    {
        return password_verify($text, $hash);
    }

    // ===== تشفير AES-256-GCM =====
    public function encrypt(string $text, string $key): string
    {
        $cipher = 'aes-256-gcm';
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher));
        $tag = '';

        $encrypted = openssl_encrypt($text, $cipher, $key, 0, $iv, $tag);

        return base64_encode($iv . $tag . $encrypted);
    }

    // ===== فك التشفير =====
    public function decrypt(string $encryptedText, string $key): string|false
    {
        $cipher = 'aes-256-gcm';
        $data = base64_decode($encryptedText);
        $iv_length = openssl_cipher_iv_length($cipher);

        $iv = substr($data, 0, $iv_length);
        $tag = substr($data, $iv_length, 16);
        $encrypted = substr($data, $iv_length + 16);

        return openssl_decrypt($encrypted, $cipher, $key, 0, $iv, $tag);
    }

    // ===== توليد مفتاح عشوائي =====
    public function generateKey(): string
    {
        return bin2hex(random_bytes(32));
    }

    // ===== توليد كلمة مرور قوية =====
    public function generatePassword(int $length = 16): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $password;
    }
}
