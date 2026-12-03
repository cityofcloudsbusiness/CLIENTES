<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    public const TYPE_NATIONAL = 'national';
    public const TYPE_STATE = 'state';
    public const TYPE_MUNICIPAL = 'municipal';
    public const TYPE_SCHOOL_RECESS = 'school_recess';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'type',
        'is_recurring_annual',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_recurring_annual' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_NATIONAL => 'Feriado Nacional',
            self::TYPE_STATE => 'Feriado Estadual',
            self::TYPE_MUNICIPAL => 'Feriado Municipal',
            self::TYPE_SCHOOL_RECESS => 'Recesso Escolar',
            default => 'Feriado',
        };
    }

    public function matchesDate(Carbon $date): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $d = $date->copy()->startOfDay();

        if ($d->betweenIncluded($this->start_date->copy()->startOfDay(), $this->end_date->copy()->startOfDay())) {
            return true;
        }

        if ($this->is_recurring_annual && $this->start_date->equalTo($this->end_date)) {
            return $d->month === $this->start_date->month && $d->day === $this->start_date->day;
        }

        return false;
    }
}
