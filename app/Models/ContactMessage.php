<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    protected $fillable = [
        'sender_name',
        'email',
        'student_type',
        'id_number',
        'year_level',
        'course',
        'subject',
        'message',
        'duplicate_hash',
        'duplicate_window',
        'ip_address',
        'user_agent',
        'read_at',
        'archived_at',
    ];

    public static function duplicateHash(string $email, string $subject, string $message): string
    {
        $normalizedEmail = static::normalizeDuplicateValue($email);
        $normalizedSubject = static::normalizeDuplicateValue($subject);
        $normalizedMessage = static::normalizeDuplicateValue($message);

        return hash('sha256', implode("\0", [$normalizedEmail, $normalizedSubject, $normalizedMessage]));
    }

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    private static function normalizeDuplicateValue(string $value): string
    {
        $normalized = preg_replace('/\s+/u', ' ', trim(Str::lower($value)));

        return $normalized ?? '';
    }
}
