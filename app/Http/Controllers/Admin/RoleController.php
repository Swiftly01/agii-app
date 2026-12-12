<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdminPermission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Services\Access\RoleService;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(private readonly RoleService $roles) {}

    public function index()
    {
        return view('admin.roles.index', ['roles' => Role::withCount('users')->where('name', '!=', RoleService::SUPER_ADMIN)->orderBy('name')->get()]);
    }

    public function create()
    {
        return $this->form(new Role);
    }

    public function edit(Role $role)
    {
        abort_if($role->name === RoleService::SUPER_ADMIN, 403);

        return $this->form($role);
    }

    public function store(RoleRequest $request)
    {
        $role = $this->roles->save(new Role, $request->validated());

        return redirect()->route('admin.roles.edit', $role)->with('success', 'Role created.');
    }

    public function update(RoleRequest $request, Role $role)
    {
        $this->roles->save($role, $request->validated());

        return back()->with('success', 'Role updated.');
    }

    public function destroy(Role $role)
    {
        $this->roles->delete($role);

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted.');
    }

    // Create and edit share one view
    private function form(Role $role)
    {
        return view('admin.roles.form', [
            'role' => $role,
            'permissions' => AdminPermission::cases(),
            'members' => $role->exists ? $role->users()->get() : collect(),
        ]);
    }
}
