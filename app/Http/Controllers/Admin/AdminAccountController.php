<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccessLevel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminAccessRequest;
use App\Http\Requests\Admin\StoreAdminAccountRequest;
use App\Models\User;
use App\Services\Access\AdminAccountService;
use App\Services\Access\RoleService;
use Spatie\Permission\Models\Role;

class AdminAccountController extends Controller
{
    public function __construct(private readonly AdminAccountService $accounts) {}

    public function index()
    {
        $users = User::with('roles')->whereIn('user_type', ['admin', 'staff'])->orderBy('first_name')->paginate(20);

        return view('admin.accounts.index', ['users' => $users]);
    }

    public function create()
    {
        return $this->form(new User);
    }

    public function store(StoreAdminAccountRequest $request)
    {
        $this->accounts->create($request->validated());

        return redirect()->route('admin.accounts.index')->with('success', 'Account created.');
    }

    public function edit(User $user)
    {
        $this->ensureManageable($user);

        return $this->form($user);
    }

    public function update(AdminAccessRequest $request, User $user)
    {
        $this->ensureManageable($user);

        $data = $request->validated();

        $this->accounts->changeAccess($user, AccessLevel::from($data['access_level']), $data['roles'] ?? []);

        return redirect()->route('admin.accounts.index')->with('success', 'Access updated.');
    }

    private function form(User $user)
    {
        return view('admin.accounts.form', [
            'user' => $user,
            'levels' => AccessLevel::cases(),
            'currentLevel' => $user->exists ? AccessLevel::of($user) : AccessLevel::Staff,
            'roles' => Role::where('name', '!=', RoleService::SUPER_ADMIN)->orderBy('name')->pluck('name'),
        ]);
    }

    // Only admin and staff accounts belong here, and nobody edits their own access
    private function ensureManageable(User $user): void
    {
        abort_unless($user->isAdmin() || $user->isStaff(), 404);
        abort_if($user->is(auth()->user()), 403, 'You cannot change your own access level.');
    }
}
