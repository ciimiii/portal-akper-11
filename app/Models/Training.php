<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\TrainingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

#[Fillable([
    'title',
    'slug',
    'type',
    'description',
    'organizer',
    'location',
    'start_date',
    'end_date',
    'registration_deadline',
    'quota',
    'fee',
    'certificate_name',
    'contact',
    'image_path',
    'is_published',
])]
class Training extends Model
{
    /** @use HasFactory<TrainingFactory> */
    use HasFactory;

    public const TYPE_PELATIHAN = 'pelatihan';
    public const TYPE_SERTIFIKASI = 'sertifikasi';

    public const STATUS_UPCOMING = 'akan datang';
    public const STATUS_ONGOING = 'berlangsung';
    public const STATUS_COMPLETED = 'selesai';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'registration_deadline' => 'date',
            'quota' => 'integer',
            'fee' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function getStatusAttribute(): string
    {
        $today = Carbon::today();

        return match (true) {
            $today->lessThan($this->start_date) => self::STATUS_UPCOMING,
            $today->lessThanOrEqualTo($this->end_date) => self::STATUS_ONGOING,
            default => self::STATUS_COMPLETED,
        };
    }

    public function getRegistrationOpenAttribute(): bool
    {
        return $this->status === self::STATUS_UPCOMING
            && Carbon::today()->lessThanOrEqualTo($this->registration_deadline);
    }

    /** @param Builder<Training> $query */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** @param Builder<Training> $query */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /** @param Builder<Training> $query */
    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        $status = str_replace('-', ' ', $status);
        $today = Carbon::today()->toDateString();

        return match ($status) {
            self::STATUS_UPCOMING => $query->where('start_date', '>', $today),
            self::STATUS_ONGOING => $query->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today),
            self::STATUS_COMPLETED => $query->where('end_date', '<', $today),
            default => throw new InvalidArgumentException('Status pelatihan tidak dikenal: '.$status),
        };
    }

    /** @param Builder<Training> $query */
    public function scopeNearest(Builder $query): Builder
    {
        return $query->published()
            ->withStatus(self::STATUS_UPCOMING)
            ->orderBy('start_date')
            ->orderBy('id');
    }

    /** @return array<string, array<int, string>> */
    public static function validationRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:trainings,slug'],
            'type' => ['required', Rule::in([self::TYPE_PELATIHAN, self::TYPE_SERTIFIKASI])],
            'description' => ['required', 'string'],
            'organizer' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date', 'before_or_equal:end_date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:start_date'],
            'quota' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'integer', 'min:0'],
            'certificate_name' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ];
    }
}
