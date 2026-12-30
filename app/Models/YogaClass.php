<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\YogaClassFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

#[Fillable([
    'class_name',
    'yoga_style',
    'instructor',
    'scheduled_at',
    'duration_minutes',
    'capacity',
    'fee',
    'venue',
    'description',
])]
class YogaClass extends Model
{
    /** @use HasFactory<YogaClassFactory> */
    use HasFactory;

    /**
     * Common yoga styles offered across studio schedules.
     *
     * @var list<string>
     */
    public const STYLES = [
        'Hatha',
        'Vinyasa',
        'Ashtanga',
        'Yin',
        'Restorative',
        'Kundalini',
        'Power Yoga',
        'Iyengar',
        'Bikram',
        'Prenatal',
    ];

    /**
     * Supported schedule filter options keyed by query parameter value.
     *
     * @var array<string, string>
     */
    public const SCHEDULE_FILTERS = [
        'all' => 'All Schedules',
        'upcoming' => 'Upcoming',
        'today' => 'Today',
        'this_week' => 'This Week',
        'past' => 'Past Classes',
    ];

    /**
     * The table associated with the model.
     */
    protected $table = 'yoga_classes';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'duration_minutes' => 'integer',
            'capacity' => 'integer',
            'fee' => 'decimal:2',
        ];
    }

    /**
     * Compute the end timestamp of the yoga class.
     */
    public function endsAt(): CarbonInterface
    {
        return $this->scheduled_at->copy()->addMinutes($this->duration_minutes);
    }

    /**
     * Determine the human-readable schedule status of the class.
     */
    public function scheduleStatus(): string
    {
        if ($this->endsAt()->isPast()) {
            return 'Completed';
        }

        if ($this->scheduled_at->isToday()) {
            return 'Today';
        }

        return 'Upcoming';
    }

    /**
     * Format the class fee for display.
     */
    public function formattedFee(): string
    {
        if ((float) $this->fee <= 0.0) {
            return 'Free';
        }

        return '₹'.number_format((float) $this->fee, 2);
    }

    /**
     * Get all bookings for this yoga class.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get confirmed bookings for this yoga class.
     */
    public function confirmedBookings(): HasMany
    {
        return $this->hasMany(Booking::class)->where('status', 'confirmed');
    }

    /**
     * Return the number of confirmed bookings, reusing eager-loaded count when available.
     */
    public function bookedCount(): int
    {
        if (array_key_exists('confirmed_bookings_count', $this->attributes)) {
            return (int) $this->attributes['confirmed_bookings_count'];
        }

        return $this->confirmedBookings()->count();
    }

    /**
     * Compute the remaining available seats for this yoga class.
     */
    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->bookedCount());
    }

    /**
     * Compute seat fill percentage (0-100) for progress indicators.
     */
    public function occupancyPercent(): int
    {
        if ($this->capacity <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->bookedCount() / $this->capacity) * 100));
    }

    /**
     * Return a deterministic accent color key for styling badges and cards.
     */
    public function styleColorKey(): string
    {
        return match (strtolower(trim($this->yoga_style))) {
            'vinyasa', 'power yoga' => 'emerald',
            'hatha', 'iyengar' => 'sage',
            'ashtanga', 'bikram' => 'terracotta',
            'yin', 'restorative' => 'plum',
            'kundalini' => 'teal',
            'prenatal' => 'rose',
            default => 'emerald',
        };
    }

    /**
     * Resolve the category cover image path for the class's yoga style.
     */
    public function categoryImage(): string
    {
        return match (strtolower(trim($this->yoga_style))) {
            'vinyasa', 'power yoga' => 'images/yoga/vinyasa.jpg',
            'hatha', 'iyengar' => 'images/yoga/hatha.jpg',
            'ashtanga', 'bikram' => 'images/yoga/ashtanga.jpg',
            'yin', 'restorative' => 'images/yoga/yin.svg',
            'kundalini' => 'images/yoga/kundalini.jpg',
            'prenatal' => 'images/yoga/prenatal.jpg',
            default => 'images/yoga/vinyasa.jpg',
        };
    }

    /**
     * Scope query by style, instructor, or class name search term.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $trimmed = trim((string) $term);

        if ($trimmed === '') {
            return $query;
        }

        $pattern = '%'.$trimmed.'%';

        return $query->where(function (Builder $subQuery) use ($pattern): void {
            $subQuery->where('yoga_style', 'like', $pattern)
                ->orWhere('instructor', 'like', $pattern)
                ->orWhere('class_name', 'like', $pattern);
        });
    }

    /**
     * Scope query to a specific yoga style.
     */
    public function scopeFilterStyle(Builder $query, ?string $style): Builder
    {
        $trimmed = trim((string) $style);

        if ($trimmed === '') {
            return $query;
        }

        return $query->where('yoga_style', $trimmed);
    }

    /**
     * Scope query by schedule window and/or specific date.
     */
    public function scopeFilterSchedule(Builder $query, ?string $schedule, ?string $date = null): Builder
    {
        $trimmedDate = trim((string) $date);

        if ($trimmedDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmedDate) === 1) {
            $parsed = Carbon::createFromFormat('Y-m-d', $trimmedDate);

            if ($parsed !== false && $parsed->format('Y-m-d') === $trimmedDate) {
                $query->whereDate('scheduled_at', $trimmedDate);
            }
        }

        return match ($schedule) {
            'upcoming' => $query->where('scheduled_at', '>=', now()),
            'today' => $query->whereDate('scheduled_at', today()),
            'this_week' => $query->whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'past' => $query->where('scheduled_at', '<', now()),
            default => $query,
        };
    }

    /**
     * Build a filtered YogaClass query with confirmed booking counts.
     *
     * @param  array{q?: string|null, style?: string|null, schedule?: string|null, date?: string|null}  $filters
     */
    public static function filteredScheduleQuery(array $filters): Builder
    {
        return self::query()
            ->withCount('confirmedBookings')
            ->search($filters['q'] ?? null)
            ->filterStyle($filters['style'] ?? null)
            ->filterSchedule($filters['schedule'] ?? null, $filters['date'] ?? null)
            ->orderBy('scheduled_at');
    }

    /**
     * Return sorted distinct yoga styles merged with standard studio presets.
     *
     * @return Collection<int, string>
     */
    public static function availableStyles(): Collection
    {
        return self::query()
            ->select('yoga_style')
            ->distinct()
            ->orderBy('yoga_style')
            ->pluck('yoga_style')
            ->merge(self::STYLES)
            ->unique()
            ->sort()
            ->values();
    }
}
