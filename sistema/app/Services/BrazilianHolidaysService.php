<?php

namespace App\Services;

use App\Models\Holiday;
use Carbon\Carbon;

class BrazilianHolidaysService
{
    /**
     * Calculate Easter Sunday for a given year (Meeus/Jones/Butcher algorithm).
     */
    public function easterDate(int $year): Carbon
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($year, $month, $day)->startOfDay();
    }

    /**
     * Return all Brazilian national holidays (plus school year-end recess) for a given year.
     *
     * @return array<int, array<string, mixed>>
     */
    public function holidaysForYear(int $year): array
    {
        $easter = $this->easterDate($year);
        $carnivalStart = $easter->copy()->subDays(48); // Segunda de Carnaval
        $carnivalEnd = $easter->copy()->subDays(46);   // Quarta-feira de Cinzas
        $goodFriday = $easter->copy()->subDays(2);     // Sexta-feira Santa
        $corpusChristi = $easter->copy()->addDays(60); // Corpus Christi

        return [
            [
                'name' => 'Confraternização Universal (Ano Novo)',
                'start_date' => "{$year}-01-01",
                'end_date' => "{$year}-01-01",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro.',
            ],
            [
                'name' => 'Carnaval (Recesso Escolar)',
                'start_date' => $carnivalStart->toDateString(),
                'end_date' => $carnivalEnd->toDateString(),
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Segunda, terça de Carnaval e quarta-feira de cinzas.',
            ],
            [
                'name' => 'Sexta-feira Santa (Paixão de Cristo)',
                'start_date' => $goodFriday->toDateString(),
                'end_date' => $goodFriday->toDateString(),
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional móvel.',
            ],
            [
                'name' => 'Tiradentes',
                'start_date' => "{$year}-04-21",
                'end_date' => "{$year}-04-21",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro.',
            ],
            [
                'name' => 'Dia Mundial do Trabalho',
                'start_date' => "{$year}-05-01",
                'end_date' => "{$year}-05-01",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro.',
            ],
            [
                'name' => 'Corpus Christi',
                'start_date' => $corpusChristi->toDateString(),
                'end_date' => $corpusChristi->toDateString(),
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Ponto facultativo / recesso escolar nacional.',
            ],
            [
                'name' => 'Independência do Brasil',
                'start_date' => "{$year}-09-07",
                'end_date' => "{$year}-09-07",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro.',
            ],
            [
                'name' => 'Nossa Senhora Aparecida',
                'start_date' => "{$year}-10-12",
                'end_date' => "{$year}-10-12",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Padroeira do Brasil — feriado nacional.',
            ],
            [
                'name' => 'Finados',
                'start_date' => "{$year}-11-02",
                'end_date' => "{$year}-11-02",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro.',
            ],
            [
                'name' => 'Proclamação da República',
                'start_date' => "{$year}-11-15",
                'end_date' => "{$year}-11-15",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro.',
            ],
            [
                'name' => 'Dia Nacional de Zumbi e da Consciência Negra',
                'start_date' => "{$year}-11-20",
                'end_date' => "{$year}-11-20",
                'type' => Holiday::TYPE_NATIONAL,
                'is_recurring_annual' => false,
                'notes' => 'Feriado nacional brasileiro (Lei nº 14.759/2023).',
            ],
            [
                'name' => 'Recesso de Natal e Fim de Ano',
                'start_date' => "{$year}-12-23",
                'end_date' => "{$year}-12-31",
                'type' => Holiday::TYPE_SCHOOL_RECESS,
                'is_recurring_annual' => false,
                'notes' => 'Recesso escolar de fim de ano — editável pelo administrador.',
            ],
        ];
    }

    /**
     * Insert missing national holidays for a given year without duplicating existing rows.
     */
    public function seedYear(int $year): int
    {
        $created = 0;

        foreach ($this->holidaysForYear($year) as $item) {
            $exists = Holiday::query()
                ->whereDate('start_date', $item['start_date'])
                ->where('name', $item['name'])
                ->exists();

            if (! $exists) {
                Holiday::query()->create(array_merge($item, ['is_active' => true]));
                $created++;
            }
        }

        return $created;
    }
}
