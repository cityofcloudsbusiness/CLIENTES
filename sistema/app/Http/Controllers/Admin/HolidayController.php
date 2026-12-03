<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Services\BrazilianHolidaysService;
use App\Services\ScheduleGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HolidayController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);

        $holidays = Holiday::query()
            ->when($year > 0, fn ($q) => $q->whereYear('start_date', $year))
            ->orderBy('start_date')
            ->get();

        $availableYears = Holiday::query()
            ->pluck('start_date')
            ->map(fn ($d) => $d->year)
            ->unique()
            ->sort()
            ->values();

        if (! $availableYears->contains(now()->year)) {
            $availableYears->push(now()->year);
        }

        return view('admin.holidays.index', compact('holidays', 'year', 'availableYears'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'type' => ['required', 'in:national,state,municipal,school_recess'],
            'is_recurring_annual' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Holiday::create([
            'name' => $data['name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?: $data['start_date'],
            'type' => $data['type'],
            'is_recurring_annual' => $request->boolean('is_recurring_annual'),
            'is_active' => true,
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Feriado / recesso adicionado! Clique em "Recalcular Cronogramas" se desejar deslocar aulas já agendadas nesta data.');
    }

    public function update(Request $request, Holiday $holiday): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'type' => ['required', 'in:national,state,municipal,school_recess'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $holiday->update([
            'name' => $data['name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?: $data['start_date'],
            'type' => $data['type'],
            'is_active' => $request->boolean('is_active'),
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Feriado atualizado.');
    }

    public function toggle(Holiday $holiday): RedirectResponse
    {
        $holiday->update(['is_active' => ! $holiday->is_active]);

        return back()->with('success', $holiday->is_active ? 'Feriado reativado no calendário.' : 'Feriado desativado (a escola terá aula nesta data).');
    }

    public function destroy(Holiday $holiday): RedirectResponse
    {
        $holiday->delete();

        return back()->with('success', 'Feriado removido do calendário.');
    }

    public function seedYear(Request $request, BrazilianHolidaysService $holidaysService): RedirectResponse
    {
        $data = $request->validate([
            'seed_year' => ['required', 'integer', 'min:2024', 'max:2035'],
        ]);

        $created = $holidaysService->seedYear((int) $data['seed_year']);

        return redirect()->route('admin.holidays.index', ['year' => $data['seed_year']])
            ->with('success', "{$created} feriado(s) nacional(is) carregado(s) para o ano de {$data['seed_year']}.");
    }

    public function recalculateSchedules(ScheduleGeneratorService $scheduler): RedirectResponse
    {
        $result = $scheduler->recalculateActiveSchedulesForHolidays();

        return back()->with(
            'success',
            "Recálculo concluído! {$result['enrollments_updated']} matrícula(s) ajustada(s) e {$result['lessons_shifted']} aula(s) deslocada(s) automaticamente para respeitar os feriados ativos."
        );
    }
}
