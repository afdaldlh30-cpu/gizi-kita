<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Hash;

trait HashesPasswordWithPlainPreview
{
    /**
     * Automatically store a bcrypt hash in `password` while keeping the varchar preview in `password_plain`.
     */
    protected static function bootHashesPasswordWithPlainPreview(): void
    {
        static::saving(function ($model): void {
            if (! $model->isDirty('password') || blank($model->password)) {
                return;
            }

            $raw = (string) $model->password;

            if (! self::isBcryptHash($raw)) {
                $model->password_plain = $raw;
                $model->password = Hash::driver('bcrypt')->make($raw);
            }
        });
    }

    /**
     * Verify a plain-text password against the stored bcrypt hash (or plain fallback).
     */
    public function verifyPassword(string $plainPassword): bool
    {
        $stored = (string) $this->password;

        if ($stored === '') {
            return false;
        }

        if (self::isBcryptHash($stored)) {
            return Hash::check($plainPassword, $stored);
        }

        return hash_equals($stored, $plainPassword);
    }

    protected static function isBcryptHash(string $value): bool
    {
        return preg_match('/^\$2[ayb]\$/', $value) === 1;
    }
}
