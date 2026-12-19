<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Category;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    public function users(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $query = User::query()->orderBy('role')->orderBy('name');

        if ($request->filled('role') && in_array($request->role, User::ROLES, true)) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function storeUser(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'password' => $validated['password'],
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->auditLogService->log(
            activity: 'user.created',
            objectType: User::class,
            objectId: $user->id,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            actor: $request->user()
        );

        return back()->with('success', "Pengguna {$user->name} ({$user->roleLabel()}) berhasil ditambahkan.");
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('updateRole', $user);

        $validated = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== User::ROLE_ADMINISTRATOR) {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan role akun Administrator Anda sendiri.']);
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        $this->auditLogService->log(
            activity: 'user.role_changed',
            objectType: User::class,
            objectId: $user->id,
            oldValues: ['role' => $oldRole],
            newValues: ['role' => $validated['role']],
            actor: $request->user()
        );

        return back()->with('success', "Role pengguna {$user->name} berhasil diubah menjadi {$user->roleLabel()}.");
    }

    public function toggleUserActive(Request $request, User $user): RedirectResponse
    {
        $this->authorize('toggleActive', $user);

        $oldStatus = $user->is_active;
        $user->update(['is_active' => ! $oldStatus]);

        $this->auditLogService->log(
            activity: 'user.status_toggled',
            objectType: User::class,
            objectId: $user->id,
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $user->is_active],
            actor: $request->user()
        );

        $label = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$label}.");
    }

    public function categories(Request $request): View
    {
        $this->authorize('viewAny', Category::class);

        $incomeCategories = Category::query()->income()->orderBy('name')->get();
        $expenseCategories = Category::query()->expense()->orderBy('name')->get();

        return view('admin.categories.index', compact('incomeCategories', 'expenseCategories'));
    }

    public function storeCategory(StoreCategoryRequest $request): RedirectResponse
    {
        $this->authorize('create', Category::class);

        $validated = $request->validated();

        $category = Category::query()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        $this->auditLogService->log(
            activity: 'category.created',
            objectType: Category::class,
            objectId: $category->id,
            newValues: $category->only(['name', 'type', 'is_active']),
            actor: $request->user()
        );

        return back()->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where(fn ($q) => $q->where('type', $category->type))
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $oldValues = $category->only(['name', 'description']);
        $category->update($validated);

        $this->auditLogService->log(
            activity: 'category.updated',
            objectType: Category::class,
            objectId: $category->id,
            oldValues: $oldValues,
            newValues: $category->only(['name', 'description']),
            actor: $request->user()
        );

        return back()->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function toggleCategory(Request $request, Category $category): RedirectResponse
    {
        $this->authorize('toggle', $category);

        $oldStatus = $category->is_active;
        $category->update(['is_active' => ! $oldStatus]);

        $this->auditLogService->log(
            activity: 'category.status_toggled',
            objectType: Category::class,
            objectId: $category->id,
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $category->is_active],
            actor: $request->user()
        );

        return back()->with('success', 'Status kategori berhasil diperbarui.');
    }

    public function settings(): View
    {
        $this->authorize('viewAny', SystemSetting::class);

        $settings = [
            'mosque_name' => SystemSetting::getValue('mosque_name', 'Masjid Agung Al-Ikhlas'),
            'mosque_address' => SystemSetting::getValue('mosque_address', ''),
            'initial_balance' => SystemSetting::getValue('initial_balance', '0.00'),
            'bendahara_can_manage_categories' => SystemSetting::getValue('bendahara_can_manage_categories', false),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(UpdateSettingsRequest $request): RedirectResponse
    {
        $this->authorize('update', SystemSetting::class);

        $validated = $request->validated();

        $oldValues = [
            'mosque_name' => SystemSetting::getValue('mosque_name'),
            'mosque_address' => SystemSetting::getValue('mosque_address'),
            'initial_balance' => SystemSetting::getValue('initial_balance'),
            'bendahara_can_manage_categories' => SystemSetting::getValue('bendahara_can_manage_categories'),
        ];

        SystemSetting::setValue('mosque_name', $validated['mosque_name'], 'string');
        SystemSetting::setValue('mosque_address', $validated['mosque_address'] ?? '', 'string');
        SystemSetting::setValue('initial_balance', number_format((float) $validated['initial_balance'], 2, '.', ''), 'decimal');
        SystemSetting::setValue('bendahara_can_manage_categories', $request->boolean('bendahara_can_manage_categories'), 'boolean');

        $this->auditLogService->log(
            activity: 'settings.updated',
            objectType: SystemSetting::class,
            oldValues: $oldValues,
            newValues: [
                'mosque_name' => $validated['mosque_name'],
                'mosque_address' => $validated['mosque_address'] ?? '',
                'initial_balance' => number_format((float) $validated['initial_balance'], 2, '.', ''),
                'bendahara_can_manage_categories' => $request->boolean('bendahara_can_manage_categories'),
            ],
            actor: $request->user()
        );

        return back()->with('success', 'Konfigurasi sistem berhasil disimpan.');
    }
}
