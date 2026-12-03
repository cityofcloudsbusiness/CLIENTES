<?php

namespace App\Services;

use App\Models\ClassGroup;
use App\Models\CurriculumLesson;
use App\Models\Enrollment;
use App\Models\Holiday;
use App\Models\StudentLesson;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScheduleGeneratorService
{
    /**
     * Find whether a given date hits an active holiday/recess.
     *
     * @param  Collection<int, Holiday>  $holidays
     */
    public function findMatchingHoliday(Carbon $date, Collection $holidays): ?Holiday
    {
        foreach ($holidays as $holiday) {
            if ($holiday->matchesDate($date)) {
                return $holiday;
            }
        }

        return null;
    }

    /**
     * Compute the next valid class date on or after $candidate matching $dayOfWeek and skipping holidays.
     *
     * @param  Collection<int, Holiday>  $holidays
     * @param  array<int, array{date: string, holiday: string}>  $skippedHolidays
     */
    public function nextValidDate(Carbon $candidate, int $dayOfWeek, Collection $holidays, array &$skippedHolidays = []): Carbon
    {
        $date = $candidate->copy()->startOfDay();

        // Snap forward to the target weekday (0=Sun..6=Sat)
        while ($date->dayOfWeek !== $dayOfWeek) {
            $date->addDay();
        }

        // Skip any active holiday or recess period (safety cap at 52 weeks)
        $guard = 0;
        while (($holiday = $this->findMatchingHoliday($date, $holidays)) !== null && $guard < 52) {
            $skippedHolidays[] = [
                'date' => $date->toDateString(),
                'holiday' => $holiday->name,
            ];
            $date->addWeek();
            $guard++;
        }

        return $date;
    }

    /**
     * Resolve ordered template lessons for an enrollment.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function resolveSyllabusLessons(Enrollment $enrollment, int $fromSequence = 1): Collection
    {
        $template = $enrollment->curriculumTemplate ?? $enrollment->course?->curriculumTemplate;

        if ($template) {
            $lessons = CurriculumLesson::query()
                ->with('module')
                ->where('curriculum_template_id', $template->id)
                ->where('sequence_number', '>=', $fromSequence)
                ->orderBy('sequence_number')
                ->get();

            if ($lessons->isNotEmpty()) {
                return $lessons->map(fn (CurriculumLesson $lesson) => [
                    'curriculum_lesson_id' => $lesson->id,
                    'sequence_number' => $lesson->sequence_number,
                    'module_title' => $lesson->module?->title ?? 'Módulo Geral',
                    'lesson_title' => $lesson->title,
                    'lesson_content' => $lesson->content,
                    'external_resource_url' => $lesson->external_resource_url,
                ]);
            }
        }

        // Fallback if a course does not have a curriculum template yet:
        // generate weekly lessons based on duration_months * 4 * lessons_per_week
        $months = max(1, (int) ($enrollment->course?->duration_months ?? 12));
        $perWeek = max(1, (int) ($enrollment->lessons_per_week ?: 1));
        $totalLessons = $months * 4 * $perWeek;
        $fallback = collect();

        for ($seq = max(1, $fromSequence); $seq <= $totalLessons; $seq++) {
            $moduleNum = (int) ceil($seq / 8);
            $fallback->push([
                'curriculum_lesson_id' => null,
                'sequence_number' => $seq,
                'module_title' => "Módulo {$moduleNum}",
                'lesson_title' => sprintf('Aula %02d — Conteúdo Programático', $seq),
                'lesson_content' => 'Conteúdo ministrado conforme planejamento semanal de 1h30.',
                'external_resource_url' => null,
            ]);
        }

        return $fallback;
    }

    /**
     * Generate full initial schedule for a newly created enrollment (or completely rebuild).
     *
     * @return array{generated: int, expected_end_date: ?string, skipped_holidays: array<int, array{date: string, holiday: string}>}
     */
    public function generateFullSchedule(Enrollment $enrollment, ?int $fromSequence = null, ?Carbon $fromDate = null, bool $clearExisting = true): array
    {
        $holidays = Holiday::query()->where('is_active', true)->orderBy('start_date')->get();
        $startSeq = max(1, $fromSequence ?? $enrollment->current_sequence_offset ?? 1);
        $syllabus = $this->resolveSyllabusLessons($enrollment, $startSeq);
        $skippedHolidays = [];

        return DB::transaction(function () use ($enrollment, $syllabus, $holidays, $fromDate, $clearExisting, &$skippedHolidays) {
            if ($clearExisting) {
                $enrollment->lessons()->delete();
            }

            $cursor = ($fromDate ?? $enrollment->start_date->copy())->startOfDay();
            $dayOfWeek = (int) $enrollment->day_of_week;
            $time = $enrollment->start_time ?: '14:00';
            $perWeek = max(1, (int) ($enrollment->lessons_per_week ?: 1));

            // Determine weekdays used per week (1x/wk = [$dayOfWeek], 2x/wk = [$dayOfWeek, ($dayOfWeek+2)%7])
            $weekdays = $this->computeWeekdays($dayOfWeek, $perWeek);
            $lastDate = null;
            $count = 0;

            foreach ($syllabus as $item) {
                $scheduledDate = $this->nextValidDateForWeekdays($cursor, $weekdays, $holidays, $skippedHolidays);

                StudentLesson::query()->create([
                    'enrollment_id' => $enrollment->id,
                    'curriculum_lesson_id' => $item['curriculum_lesson_id'],
                    'sequence_number' => $item['sequence_number'],
                    'module_title' => $item['module_title'],
                    'lesson_title' => $item['lesson_title'],
                    'lesson_content' => $item['lesson_content'],
                    'external_resource_url' => $item['external_resource_url'],
                    'scheduled_date' => $scheduledDate->toDateString(),
                    'scheduled_time' => $time,
                    'attendance_status' => StudentLesson::STATUS_SCHEDULED,
                    'is_locked_history' => false,
                ]);

                $lastDate = $scheduledDate->copy();
                $cursor = $scheduledDate->copy()->addDay();
                $count++;
            }

            $enrollment->update([
                'expected_end_date' => $lastDate?->toDateString(),
            ]);

            return [
                'generated' => $count,
                'expected_end_date' => $lastDate?->toDateString(),
                'skipped_holidays' => $skippedHolidays,
            ];
        });
    }

    /**
     * Adjust schedule when a student changes class group or jumps forward/backward to a different module/lesson.
     * Preserves all historical/marked attendance records and rebuilds every upcoming lesson cleanly!
     *
     * @return array{preserved: int, generated: int, expected_end_date: ?string, skipped_holidays: array<int, array{date: string, holiday: string}>}
     */
    public function adjustScheduleForTransfer(
        Enrollment $enrollment,
        ?int $newClassGroupId,
        int $fromSequence,
        Carbon $effectiveDate,
        ?int $dayOfWeek = null,
        ?string $startTime = null,
        ?string $note = null
    ): array {
        $holidays = Holiday::query()->where('is_active', true)->orderBy('start_date')->get();
        $skippedHolidays = [];

        return DB::transaction(function () use (
            $enrollment,
            $newClassGroupId,
            $fromSequence,
            $effectiveDate,
            $dayOfWeek,
            $startTime,
            $note,
            $holidays,
            &$skippedHolidays
        ) {
            if ($newClassGroupId) {
                $classGroup = ClassGroup::find($newClassGroupId);
                if ($classGroup) {
                    $dayOfWeek = $dayOfWeek ?? $classGroup->day_of_week;
                    $startTime = $startTime ?? $classGroup->start_time;
                }
            }

            $resolvedDay = $dayOfWeek !== null ? $dayOfWeek : (int) $enrollment->day_of_week;
            $resolvedTime = ($startTime !== null && $startTime !== '') ? $startTime : ($enrollment->start_time ?: '14:00');

            // Lock all historical lessons that already have attendance marked
            $enrollment->lessons()
                ->where('attendance_status', '!=', StudentLesson::STATUS_SCHEDULED)
                ->update(['is_locked_history' => true]);

            $preservedCount = $enrollment->lessons()
                ->where('is_locked_history', true)
                ->count();

            // Delete all remaining uncompleted scheduled lessons
            $enrollment->lessons()
                ->where('is_locked_history', false)
                ->where('attendance_status', StudentLesson::STATUS_SCHEDULED)
                ->delete();

            // Update enrollment metadata
            $notesUpdated = $enrollment->notes;
            if ($note) {
                $stamp = now()->format('d/m/Y H:i');
                $notesUpdated = trim(($notesUpdated ? $notesUpdated."\n" : '')."[Ajuste {$stamp}] {$note}");
            }

            $enrollment->update([
                'class_group_id' => $newClassGroupId ?: $enrollment->class_group_id,
                'day_of_week' => $resolvedDay,
                'start_time' => $resolvedTime,
                'current_sequence_offset' => max(1, $fromSequence),
                'notes' => $notesUpdated,
            ]);

            $enrollment->refresh();

            $syllabus = $this->resolveSyllabusLessons($enrollment, max(1, $fromSequence));
            $weekdays = $this->computeWeekdays($resolvedDay, max(1, (int) ($enrollment->lessons_per_week ?: 1)));
            $cursor = $effectiveDate->copy()->startOfDay();
            $lastDate = null;
            $generated = 0;

            foreach ($syllabus as $item) {
                $scheduledDate = $this->nextValidDateForWeekdays($cursor, $weekdays, $holidays, $skippedHolidays);

                StudentLesson::query()->create([
                    'enrollment_id' => $enrollment->id,
                    'curriculum_lesson_id' => $item['curriculum_lesson_id'],
                    'sequence_number' => $item['sequence_number'],
                    'module_title' => $item['module_title'],
                    'lesson_title' => $item['lesson_title'],
                    'lesson_content' => $item['lesson_content'],
                    'external_resource_url' => $item['external_resource_url'],
                    'scheduled_date' => $scheduledDate->toDateString(),
                    'scheduled_time' => $resolvedTime,
                    'attendance_status' => StudentLesson::STATUS_SCHEDULED,
                    'is_locked_history' => false,
                ]);

                $lastDate = $scheduledDate->copy();
                $cursor = $scheduledDate->copy()->addDay();
                $generated++;
            }

            $maxDate = $enrollment->lessons()->max('scheduled_date');
            $resolvedEndDate = $maxDate
                ? Carbon::parse($maxDate)->toDateString()
                : $lastDate?->toDateString();

            $enrollment->update([
                'expected_end_date' => $resolvedEndDate,
            ]);

            return [
                'preserved' => $preservedCount,
                'generated' => $generated,
                'expected_end_date' => $resolvedEndDate,
                'skipped_holidays' => $skippedHolidays,
            ];
        });
    }

    /**
     * Reschedule an ENTIRE ClassGroup to a new weekday, time, and starting module/lesson from a given date.
     * Preserves all historical marked attendance for every student and recalculates all future lessons!
     *
     * @return array{students_updated: int, lessons_generated: int, expected_end_date: ?string}
     */
    public function rescheduleClassGroup(
        ClassGroup $classGroup,
        int $newDayOfWeek,
        string $newStartTime,
        int $fromSequence,
        Carbon $effectiveDate,
        ?string $note = null
    ): array {
        return DB::transaction(function () use ($classGroup, $newDayOfWeek, $newStartTime, $fromSequence, $effectiveDate, $note) {
            $classGroup->update([
                'day_of_week' => $newDayOfWeek,
                'start_time' => $newStartTime,
                'current_sequence_number' => max(1, $fromSequence),
            ]);

            $enrollments = $classGroup->activeEnrollments()->get();
            $studentsUpdated = 0;
            $totalGenerated = 0;
            $latestEnd = null;

            foreach ($enrollments as $enrollment) {
                $res = $this->adjustScheduleForTransfer(
                    enrollment: $enrollment,
                    newClassGroupId: $classGroup->id,
                    fromSequence: max(1, $fromSequence),
                    effectiveDate: $effectiveDate,
                    dayOfWeek: $newDayOfWeek,
                    startTime: $newStartTime,
                    note: $note ?: "Reajuste coletivo da turma {$classGroup->name}."
                );

                $studentsUpdated++;
                $totalGenerated += $res['generated'];
                if ($res['expected_end_date'] && (! $latestEnd || $res['expected_end_date'] > $latestEnd)) {
                    $latestEnd = $res['expected_end_date'];
                }
            }

            return [
                'students_updated' => $studentsUpdated,
                'lessons_generated' => $totalGenerated,
                'expected_end_date' => $latestEnd,
            ];
        });
    }

    /**
     * Recalculate future scheduled lesson dates for all active enrollments so newly added/edited holidays are respected.
     *
     * @return array{enrollments_updated: int, lessons_shifted: int}
     */
    public function recalculateActiveSchedulesForHolidays(): array
    {
        $holidays = Holiday::query()->where('is_active', true)->orderBy('start_date')->get();
        $enrollments = Enrollment::query()
            ->where('status', Enrollment::STATUS_ACTIVE)
            ->with(['lessons' => fn ($q) => $q->orderBy('scheduled_date')->orderBy('sequence_number')])
            ->get();

        $enrollmentsUpdated = 0;
        $lessonsShifted = 0;

        foreach ($enrollments as $enrollment) {
            $futureLessons = $enrollment->lessons
                ->where('attendance_status', StudentLesson::STATUS_SCHEDULED)
                ->sortBy(['scheduled_date', 'sequence_number'])
                ->values();

            if ($futureLessons->isEmpty()) {
                continue;
            }

            $weekdays = $this->computeWeekdays((int) $enrollment->day_of_week, max(1, (int) ($enrollment->lessons_per_week ?: 1)));
            $firstScheduled = $futureLessons->first()->scheduled_date->copy();
            $cursor = $firstScheduled->isPast() ? now()->startOfDay() : $firstScheduled;
            $changedThisEnrollment = false;
            $skipped = [];

            foreach ($futureLessons as $lesson) {
                $newDate = $this->nextValidDateForWeekdays($cursor, $weekdays, $holidays, $skipped);

                if ($lesson->scheduled_date->toDateString() !== $newDate->toDateString()) {
                    $lesson->update(['scheduled_date' => $newDate->toDateString()]);
                    $lessonsShifted++;
                    $changedThisEnrollment = true;
                }

                $cursor = $newDate->copy()->addDay();
            }

            if ($changedThisEnrollment) {
                $maxDate = $enrollment->lessons()->max('scheduled_date');
                $enrollment->update(['expected_end_date' => $maxDate]);
                $enrollmentsUpdated++;
            }
        }

        return [
            'enrollments_updated' => $enrollmentsUpdated,
            'lessons_shifted' => $lessonsShifted,
        ];
    }

    /**
     * Compute weekday list for 1x, 2x, or 3x per week schedules.
     *
     * @return array<int, int>
     */
    protected function computeWeekdays(int $primaryDay, int $lessonsPerWeek): array
    {
        if ($lessonsPerWeek <= 1) {
            return [$primaryDay];
        }

        if ($lessonsPerWeek === 2) {
            $second = ($primaryDay + 2) % 7;
            if ($second === 0) {
                $second = 1;
            }

            return array_values(array_unique([$primaryDay, $second]));
        }

        // 3x/week fallback: Mon/Wed/Fri or spaced every 2 days skipping Sunday
        $days = [$primaryDay];
        $next = $primaryDay;
        while (count($days) < min(5, $lessonsPerWeek)) {
            $next = ($next + 2) % 7;
            if ($next === 0) {
                $next = 1;
            }
            if (! in_array($next, $days, true)) {
                $days[] = $next;
            } else {
                $next = ($next + 1) % 7;
            }
        }

        return $days;
    }

    /**
     * Find the next valid date matching any allowed weekday and not falling on a holiday.
     *
     * @param  array<int, int>  $weekdays
     * @param  Collection<int, Holiday>  $holidays
     * @param  array<int, array{date: string, holiday: string}>  $skippedHolidays
     */
    protected function nextValidDateForWeekdays(Carbon $cursor, array $weekdays, Collection $holidays, array &$skippedHolidays = []): Carbon
    {
        $date = $cursor->copy()->startOfDay();
        $guard = 0;

        while ($guard < 400) {
            if (in_array($date->dayOfWeek, $weekdays, true)) {
                $holiday = $this->findMatchingHoliday($date, $holidays);
                if ($holiday === null) {
                    return $date;
                }
                $skippedHolidays[] = [
                    'date' => $date->toDateString(),
                    'holiday' => $holiday->name,
                ];
            }
            $date->addDay();
            $guard++;
        }

        return $date;
    }
}
