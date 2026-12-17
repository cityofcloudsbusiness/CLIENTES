<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupremeManagerController extends Controller
{
    public function listCtrs(Request $request): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        if (! $actor->isSupremeManager()) {
            return response()->json([
                'message' => 'Acesso restrito ao Gestor Supremo.',
            ], 403);
        }

        $search = trim((string) $request->query('search', ''));

        $query = User::query()
            ->with(['unit:id,code,name', 'jobRole:id,slug,name'])
            ->orderByRaw("CASE access_role WHEN 'supreme_manager' THEN 1 WHEN 'manager' THEN 2 ELSE 3 END")
            ->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('ctr_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $users = $query->get()->map(fn (User $u): array => [
            'id' => $u->id,
            'ctr_code' => $u->ctr_code,
            'name' => $u->name,
            'unit_name' => $u->unit?->name ?? 'LOG TRF',
            'role_name' => $u->jobRole?->name ?? 'Colaborador',
            'access_role' => $u->access_role ?? ($u->is_admin ? 'manager' : 'driver'),
            'approved_at' => $u->approved_at?->toIso8601String(),
            'is_active' => (bool) $u->is_active,
        ]);

        return response()->json([
            'ctrs' => $users,
            'summary' => [
                'total' => $users->count(),
                'supreme_count' => $users->where('access_role', 'supreme_manager')->count(),
                'managers_count' => $users->where('access_role', 'manager')->count(),
                'drivers_count' => $users->where('access_role', 'driver')->count(),
            ],
        ]);
    }

    public function updateCtrRole(Request $request, User $user): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        if (! $actor->isSupremeManager()) {
            return response()->json([
                'message' => 'Somente o Gestor Supremo pode aprovar ou revogar CTRs de Gestor.',
            ], 403);
        }

        if ($user->id === $actor->id || $user->isSupremeManager()) {
            return response()->json([
                'message' => 'Não é possível alterar o perfil do Gestor Supremo por esta tela.',
            ], 422);
        }

        $validated = $request->validate([
            'access_role' => ['required', 'string', 'in:driver,manager'],
        ]);

        $newRole = $validated['access_role'];
        $user->access_role = $newRole;
        $user->is_admin = $newRole === 'manager';
        $user->approved_by_user_id = $newRole === 'manager' ? $actor->id : null;
        $user->approved_at = $newRole === 'manager' ? now() : null;
        $user->save();

        AuditLog::query()->create([
            'user_id' => $actor->id,
            'action' => $newRole === 'manager' ? 'supreme_approved_manager_ctr' : 'supreme_revoked_manager_ctr',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'metadata' => [
                'target_ctr' => $user->ctr_code,
                'target_name' => $user->name,
                'new_access_role' => $newRole,
            ],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => $newRole === 'manager'
                ? "CTR {$user->ctr_code} ({$user->name}) aprovada como GESTOR com sucesso!"
                : "CTR {$user->ctr_code} ({$user->name}) retornada para perfil CAMINHONEIRO.",
            'user' => [
                'id' => $user->id,
                'ctr_code' => $user->ctr_code,
                'name' => $user->name,
                'access_role' => $user->access_role,
                'approved_at' => $user->approved_at?->toIso8601String(),
            ],
        ]);
    }
}
