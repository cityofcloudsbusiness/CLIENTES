<?php

namespace App\Services;

use App\Models\Challenge;
use App\Models\SpacedRepetitionItem;
use App\Models\User;

class SpacedRepetitionService
{
    /**
     * Threshold in seconds indicating hesitation/uncertainty (never penalized, used to reinforce retention).
     */
    private const HESITATION_THRESHOLD_SECONDS = 45;

    /**
     * Schedule or advance an item across 1-day, 7-day, and 30-day retention checkpoints.
     *
     * @return array{stage: string, next_review_at: string, interval_days: int, reason: string}
     */
    public function recordOutcome(
        User $user,
        Challenge $challenge,
        bool $isCorrect,
        int $hesitationSeconds,
        bool $isSpacedReview = false,
    ): array {
        $hesitated = $hesitationSeconds >= self::HESITATION_THRESHOLD_SECONDS;
        $existing = SpacedRepetitionItem::query()
            ->where('user_id', $user->id)
            ->where('challenge_id', $challenge->id)
            ->first();

        // Wrong answer or hesitant first attempt enters or resets to Day 1 reinforcement
        if (! $isCorrect) {
            $item = SpacedRepetitionItem::query()->updateOrCreate(
                ['user_id' => $user->id, 'challenge_id' => $challenge->id],
                [
                    'stage' => 'day_1',
                    'ease_factor' => max(1.30, ($existing?->ease_factor ?? 2.30) - 0.25),
                    'consecutive_correct' => 0,
                    'error_count' => ($existing?->error_count ?? 0) + 1,
                    'hesitation_flagged' => $hesitated,
                    'next_review_at' => now()->addDay(),
                    'last_reviewed_at' => now(),
                    'retained_day_7' => $existing?->stage === 'day_7' ? false : $existing?->retained_day_7,
                    'retained_day_30' => $existing?->stage === 'day_30' ? false : $existing?->retained_day_30,
                ]
            );

            return [
                'stage' => $item->stage,
                'next_review_at' => $item->next_review_at->toIso8601String(),
                'interval_days' => 1,
                'reason' => 'Reagendado para reforço em 1 dia para consolidar o procedimento seguro.',
            ];
        }

        // Correct answer: advance through Day 1 -> Day 7 -> Day 30 -> Mastered
        if ($existing === null) {
            $initialStage = $hesitated ? 'day_1' : 'day_7';
            $intervalDays = $hesitated ? 1 : 7;

            $item = SpacedRepetitionItem::query()->create([
                'user_id' => $user->id,
                'challenge_id' => $challenge->id,
                'stage' => $initialStage,
                'ease_factor' => $hesitated ? 2.20 : 2.50,
                'consecutive_correct' => 1,
                'error_count' => 0,
                'hesitation_flagged' => $hesitated,
                'next_review_at' => now()->addDays($intervalDays),
                'last_reviewed_at' => now(),
            ]);

            return [
                'stage' => $item->stage,
                'next_review_at' => $item->next_review_at->toIso8601String(),
                'interval_days' => $intervalDays,
                'reason' => $hesitated
                    ? 'Acertou com reflexão prolongada: revisão rápida programada em 1 dia.'
                    : 'Excelente! Revisão de retenção programada para 7 dias.',
            ];
        }

        $previousStage = $existing->stage;
        $nextStage = match ($previousStage) {
            'day_1' => 'day_7',
            'day_7' => 'day_30',
            default => 'mastered',
        };

        $intervalDays = match ($nextStage) {
            'day_7' => 7,
            'day_30' => 30,
            default => 60,
        };

        $existing->stage = $nextStage;
        $existing->ease_factor = min(3.00, $existing->ease_factor + 0.15);
        $existing->consecutive_correct = $existing->consecutive_correct + 1;
        $existing->hesitation_flagged = $hesitated;
        $existing->last_reviewed_at = now();
        $existing->next_review_at = now()->addDays($intervalDays);

        if ($isSpacedReview && $previousStage === 'day_7') {
            $existing->retained_day_7 = true;
        }
        if ($isSpacedReview && $previousStage === 'day_30') {
            $existing->retained_day_30 = true;
        }

        $existing->save();

        return [
            'stage' => $existing->stage,
            'next_review_at' => $existing->next_review_at->toIso8601String(),
            'interval_days' => $intervalDays,
            'reason' => match ($nextStage) {
                'day_7' => 'Evoluiu para retenção de 7 dias! Próxima revisão em 7 dias.',
                'day_30' => 'Retenção de 7 dias comprovada! Check-in final programado em 30 dias.',
                default => 'Conhecimento consolidado (Retenção 30 dias comprovada)!',
            },
        ];
    }

    /**
     * Get the user's spaced repetition queue and retention summary.
     *
     * @return array<string, mixed>
     */
    public function getQueueForUser(User $user): array
    {
        $items = SpacedRepetitionItem::query()
            ->with(['challenge.safetyTrack', 'challenge.options', 'challenge.hotspots'])
            ->where('user_id', $user->id)
            ->orderBy('next_review_at')
            ->get();

        $due = $items->filter(fn (SpacedRepetitionItem $item): bool => $item->next_review_at->isPast() && $item->stage !== 'mastered')->values();
        $upcoming = $items->filter(fn (SpacedRepetitionItem $item): bool => $item->next_review_at->isFuture() && $item->stage !== 'mastered')->values();
        $mastered = $items->where('stage', 'mastered')->values();

        return [
            'due_count' => $due->count(),
            'upcoming_count' => $upcoming->count(),
            'mastered_count' => $mastered->count(),
            'due_items' => $due->map(fn (SpacedRepetitionItem $item): array => $this->formatItem($item))->all(),
            'upcoming_items' => $upcoming->take(6)->map(fn (SpacedRepetitionItem $item): array => $this->formatItem($item))->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatItem(SpacedRepetitionItem $item): array
    {
        $stageLabels = [
            'day_1' => 'Reforço 1 Dia',
            'day_7' => 'Retenção 7 Dias',
            'day_30' => 'Retenção 30 Dias',
            'mastered' => 'Dominado',
        ];

        return [
            'id' => $item->id,
            'stage' => $item->stage,
            'stage_label' => $stageLabels[$item->stage] ?? $item->stage,
            'error_count' => $item->error_count,
            'hesitation_flagged' => $item->hesitation_flagged,
            'consecutive_correct' => $item->consecutive_correct,
            'next_review_at' => $item->next_review_at->toIso8601String(),
            'is_due' => $item->next_review_at->isPast(),
            'challenge' => $item->challenge,
        ];
    }
}
