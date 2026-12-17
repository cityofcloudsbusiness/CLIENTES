<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RefreshRankingCacheJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ?int $unitId = null,
        public ?int $jobRoleId = null,
    ) {}

    public function handle(): void
    {
        $this->warmScope('ranking:general', null, null);

        if ($this->unitId !== null) {
            $this->warmScope("ranking:unit:{$this->unitId}", $this->unitId, null);
        }

        if ($this->jobRoleId !== null) {
            $this->warmScope("ranking:role:{$this->jobRoleId}", null, $this->jobRoleId);
        }
    }

    private function warmScope(string $key, ?int $unitId, ?int $jobRoleId): void
    {
        $query = User::query()
            ->with(['unit:id,code,name', 'jobRole:id,slug,name'])
            ->where('is_active', true)
            ->where('is_admin', false)
            ->orderByDesc('xp_total')
            ->orderByDesc('streak_days')
            ->orderBy('name');

        if ($unitId !== null) {
            $query->where('unit_id', $unitId);
        }

        if ($jobRoleId !== null) {
            $query->where('job_role_id', $jobRoleId);
        }

        $entries = $query->get()->values()->map(fn (User $u, int $index): array => [
            'position' => $index + 1,
            'user_id' => $u->id,
            'ctr_code' => $u->ctr_code,
            'name' => $u->name,
            'avatar_initials' => $u->avatar_initials ?: strtoupper(substr($u->name, 0, 2)),
            'unit_name' => $u->unit?->name ?? 'LOG TRF',
            'role_name' => $u->jobRole?->name ?? 'Colaborador',
            'xp_total' => (int) $u->xp_total,
            'level' => (int) $u->level,
            'rank_title' => (string) $u->rank_title,
            'streak_days' => (int) $u->streak_days,
        ])->all();

        Cache::put($key, $entries, now()->addMinutes(5));
    }
}
