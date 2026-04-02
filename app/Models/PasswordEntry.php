<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class PasswordEntry extends SnipeModel
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'salt',
        'fields',
    ];

    public function setFieldsAttribute($value): void
    {
        $fields = is_array($value) ? $value : [];
        $salt = $this->attributes['salt'] ?? Str::random(32);

        $this->attributes['salt'] = $salt;
        $this->attributes['fields'] = json_encode($this->encryptFields($fields, $salt));
    }

    public function getFieldsAttribute($value): array
    {
        $decoded = json_decode((string) $value, true);

        if (!is_array($decoded)) {
            return [];
        }

        return $this->decryptFields($decoded, (string) ($this->attributes['salt'] ?? ''));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param array<int, array<string, string>> $fields
     * @return array<int, array<string, string>>
     */
    private function encryptFields(array $fields, string $salt): array
    {
        $encrypted = [];

        foreach ($fields as $field) {
            if (!is_array($field)) {
                continue;
            }

            $encryptedField = [];

            foreach ($field as $fieldKey => $rawValue) {
                $encryptedField[(string) $fieldKey] = Crypt::encryptString($salt.'::'.(string) $rawValue);
            }

            $encrypted[] = $encryptedField;
        }

        return $encrypted;
    }

    /**
     * @param array<int, array<string, string>> $fields
     * @return array<int, array<string, string>>
     */
    private function decryptFields(array $fields, string $salt): array
    {
        $decrypted = [];

        foreach ($fields as $field) {
            if (!is_array($field)) {
                continue;
            }

            $decryptedField = [];

            foreach ($field as $fieldKey => $storedValue) {
                $plainValue = (string) $storedValue;

                try {
                    $payload = Crypt::decryptString((string) $storedValue);
                    $prefix = $salt.'::';

                    if ($salt !== '' && str_starts_with($payload, $prefix)) {
                        $plainValue = substr($payload, strlen($prefix));
                    }
                } catch (\Throwable $e) {
                    // Keep raw value if decryption fails (legacy/plain data safety).
                    $plainValue = (string) $storedValue;
                }

                $decryptedField[(string) $fieldKey] = $plainValue;
            }

            $decrypted[] = $decryptedField;
        }

        return $decrypted;
    }
}
