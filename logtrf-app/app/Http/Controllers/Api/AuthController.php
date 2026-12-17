<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\JobRole;
use App\Models\Unit;
use App\Models\User;
use App\Services\GamificationService;
use App\Services\SpacedRepetitionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        private GamificationService $gamification,
        private SpacedRepetitionService $spacedRepetition,
    ) {}

    public function onboardingMeta(): JsonResponse
    {
        return response()->json([
            'units' => Unit::query()->where('is_active', true)->orderByDesc('is_pilot_unit')->orderBy('name')->get(['id', 'code', 'name', 'city', 'state', 'is_pilot_unit']),
            'roles' => JobRole::query()->where('is_active', true)->orderBy('id')->get(['id', 'slug', 'name', 'category', 'icon', 'description', 'is_leadership']),
            'shifts' => [
                ['value' => 'manha', 'label' => 'Turno Manhã'],
                ['value' => 'tarde', 'label' => 'Turno Tarde'],
                ['value' => 'noite', 'label' => 'Turno Noite / Transferência'],
                ['value' => 'administrativo', 'label' => 'Administrativo / Liderança'],
            ],
            'demo_accounts' => [
                ['ctr_code' => 'CTR-10482', 'pin' => '1234', 'role' => 'driver', 'label' => 'Carlos Eduardo (Caminhoneiro · 0 XP · Joguinho)'],
                ['ctr_code' => 'CTR-90001', 'pin' => '9000', 'role' => 'manager', 'label' => 'Marina Oliveira (Gestora · Estatísticas & Configurador)'],
                ['ctr_code' => 'CTR-00001', 'pin' => '0000', 'role' => 'supreme_manager', 'label' => 'Ricardo Almeida (Gestor Supremo · Aprovar CTRs)'],
            ],
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ctr_code' => ['required', 'string', 'max:30'],
            'credential' => ['required', 'string', 'min:4', 'max:64'],
            'remember' => ['boolean'],
        ]);

        $normalizedCtr = $this->normalizeCtr($validated['ctr_code']);

        $user = User::query()
            ->with(['unit', 'jobRole', 'badges'])
            ->whereRaw('UPPER(ctr_code) = ?', [$normalizedCtr])
            ->where('is_active', true)
            ->first();

        if ($user === null) {
            return response()->json([
                'message' => 'CTR / Matrícula não encontrada. Use o botão "Primeiro Acesso" para ativar seu cadastro.',
            ], 422);
        }

        $credential = trim($validated['credential']);
        $validCredential = ($user->pin_hash !== null && Hash::check($credential, $user->pin_hash))
            || Hash::check($credential, $user->password)
            || ($user->cpf_last4 !== null && $credential === $user->cpf_last4);

        if (! $validCredential) {
            return response()->json([
                'message' => 'PIN, senha ou 4 últimos dígitos do CPF inválidos para este CTR.',
            ], 422);
        }

        Auth::login($user, (bool) ($validated['remember'] ?? true));
        $request->session()->regenerate();

        $user->increment('login_count');
        $user->refresh();
        $user->load(['unit', 'jobRole', 'badges']);

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'auth_login_ctr',
            'metadata' => ['ctr_code' => $user->ctr_code],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json([
            'user' => $this->formatUserPayload($user),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ctr_code' => ['required', 'string', 'max:30'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'cpf' => ['required', 'string', 'min:4', 'max:18'],
            'pin' => ['required', 'string', 'min:4', 'max:20'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'job_role_id' => ['required', 'integer', 'exists:job_roles,id'],
            'shift' => ['required', 'string', 'in:manha,tarde,noite,administrativo'],
            'remember' => ['boolean'],
        ]);

        $normalizedCtr = $this->normalizeCtr($validated['ctr_code']);

        if (User::query()->whereRaw('UPPER(ctr_code) = ?', [$normalizedCtr])->exists()) {
            return response()->json([
                'message' => 'Este CTR já possui acesso ativo. Volte para "Entrar" e informe seu PIN ou CPF.',
            ], 422);
        }

        $digitsCpf = preg_replace('/\D+/', '', $validated['cpf']) ?? '';
        $cpfLast4 = strlen($digitsCpf) >= 4 ? substr($digitsCpf, -4) : str_pad($digitsCpf, 4, '0', STR_PAD_LEFT);

        $parts = preg_split('/\s+/', trim($validated['name'])) ?: ['CO'];
        $initials = strtoupper(substr($parts[0], 0, 1).(isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));
        $role = JobRole::query()->findOrFail($validated['job_role_id']);

        $pinHash = Hash::make($validated['pin']);

        $user = User::query()->create([
            'ctr_code' => $normalizedCtr,
            'name' => trim($validated['name']),
            'email' => strtolower(str_replace('-', '', $normalizedCtr)).'@uberlandiarefrescos.com.br',
            'cpf_last4' => $cpfLast4,
            'cpf_hash' => Hash::make($digitsCpf !== '' ? $digitsCpf : $cpfLast4),
            'password' => $pinHash,
            'pin_hash' => $pinHash,
            'unit_id' => $validated['unit_id'],
            'job_role_id' => $validated['job_role_id'],
            'shift' => $validated['shift'],
            'xp_total' => 0,
            'level' => 1,
            'rank_title' => 'Recruta da Prevenção',
            'streak_days' => 0,
            'longest_streak' => 0,
            'last_activity_date' => null,
            'is_admin' => false,
            'access_role' => 'driver',
            'is_active' => true,
            'login_count' => 1,
            'has_completed_tutorial' => false,
            'avatar_initials' => $initials,
        ]);

        $user->load(['unit', 'jobRole', 'badges']);
        Auth::login($user, (bool) ($validated['remember'] ?? true));
        $request->session()->regenerate();

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'auth_first_access_registered',
            'metadata' => ['ctr_code' => $user->ctr_code, 'unit_id' => $user->unit_id, 'job_role_id' => $user->job_role_id],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json([
            'user' => $this->formatUserPayload($user),
        ], 201);
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            return response()->json(['user' => null]);
        }

        $user->load(['unit', 'jobRole', 'badges']);

        return response()->json([
            'user' => $this->formatUserPayload($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true]);
    }

    public function completeTutorial(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user->has_completed_tutorial = true;
        $user->tutorial_completed_at = now();
        $user->save();

        $user->load(['unit', 'jobRole', 'badges']);

        return response()->json([
            'ok' => true,
            'user' => $this->formatUserPayload($user),
        ]);
    }

    private function normalizeCtr(string $raw): string
    {
        $clean = strtoupper(trim($raw));
        if (ctype_digit($clean)) {
            return 'CTR-'.$clean;
        }

        return $clean;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUserPayload(User $user): array
    {
        $ranking = $this->gamification->getRanking($user, 'unit');
        $memory = $this->spacedRepetition->getQueueForUser($user);

        return [
            'id' => $user->id,
            'ctr_code' => $user->ctr_code,
            'name' => $user->name,
            'avatar_initials' => $user->avatar_initials ?: strtoupper(substr($user->name, 0, 2)),
            'shift' => $user->shift,
            'unit' => $user->unit?->only(['id', 'code', 'name', 'city', 'state']),
            'job_role' => $user->jobRole?->only(['id', 'slug', 'name', 'category', 'is_leadership']),
            'is_admin' => $user->is_admin,
            'access_role' => $user->access_role ?? ($user->is_admin ? 'manager' : 'driver'),
            'is_manager' => $user->isManager(),
            'is_supreme_manager' => $user->isSupremeManager(),
            'is_leadership' => $user->isLeadershipOrAdmin(),
            'login_count' => (int) $user->login_count,
            'has_completed_tutorial' => (bool) $user->has_completed_tutorial,
            'xp_total' => (int) $user->xp_total,
            'level' => (int) $user->level,
            'rank_title' => $user->rank_title,
            'level_progress' => $user->levelProgress(),
            'streak_days' => (int) $user->streak_days,
            'longest_streak' => (int) $user->longest_streak,
            'unit_rank_position' => $ranking['user_position'],
            'unit_rank_total' => $ranking['total_competitors'],
            'memory_due_count' => $memory['due_count'],
            'badges' => $user->badges->map(fn ($b): array => [
                'id' => $b->id,
                'code' => $b->code,
                'name' => $b->name,
                'description' => $b->description,
                'icon' => $b->icon,
                'color_hex' => $b->color_hex,
                'tier' => $b->tier,
                'awarded_at' => $b->pivot->awarded_at,
            ])->values()->all(),
        ];
    }
}
