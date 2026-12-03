<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $roleFilter = $request->query('role', 'all');
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($roleFilter !== 'all', fn ($q) => $q->where('role', $roleFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('cpf', 'like', "%{$search}%");
                });
            })
            ->with(['students', 'teachingClasses'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $allStudents = User::where('role', User::ROLE_STUDENT)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'cpf', 'phone']);

        return view('admin.users.index', compact('users', 'roleFilter', 'search', 'allStudents'));
    }

    public function updateGuardianStudents(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isGuardian(), 404);

        $data = $request->validate([
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['exists:users,id'],
            'relationship' => ['nullable', 'string', 'max:50'],
        ]);

        $rel = ($data['relationship'] ?? null) ?: 'Responsável';
        $sync = [];
        foreach ($data['student_ids'] ?? [] as $sid) {
            $sync[$sid] = ['relationship' => $rel];
        }

        $user->students()->sync($sync);

        return back()->with('success', "Alunos vinculados ao responsável {$user->name} atualizados com sucesso!");
    }

    public function searchStudents(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('cpf', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->limit(30)
            ->get(['id', 'name', 'email', 'cpf', 'phone']);

        return response()->json($students);
    }

    public function searchGuardians(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $guardians = User::query()
            ->where('role', User::ROLE_GUARDIAN)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('cpf', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->limit(30)
            ->get(['id', 'name', 'email', 'cpf', 'phone']);

        return response()->json($guardians);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,teacher,guardian'],
            'phone' => ['nullable', 'string', 'max:30'],
            'cpf' => ['nullable', 'string', 'max:20'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['exists:users,id'],
            'relationship' => ['nullable', 'string', 'max:50'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'cpf' => $data['cpf'] ?? null,
            'is_active' => true,
        ]);

        if ($user->isGuardian() && ! empty($data['student_ids'])) {
            $rel = $data['relationship'] ?: 'Responsável';
            $sync = [];
            foreach ($data['student_ids'] as $sid) {
                $sync[$sid] = ['relationship' => $rel];
            }
            $user->students()->sync($sync);
        }

        return back()->with('success', $user->roleLabel().' cadastrado(a) com sucesso!');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Você não pode desativar sua própria conta.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status de acesso atualizado.');
    }

    public function settings(): View
    {
        $settings = Setting::allCached();

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_short_name' => ['required', 'string', 'max:100'],
            'school_tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'seo_keywords' => ['nullable', 'string', 'max:320'],
        ]);

        foreach ($data as $key => $value) {
            Setting::setValue($key, $value);
        }

        return back()->with('success', 'Configurações institucionais e de SEO salvas com sucesso!');
    }
}
