<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::query()
            ->with('permissions')
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->paginate(10);

        $allPermissions = Permission::orderBy('name')->get();

        return view('pages.admin.roles.index', compact('roles', 'allPermissions'));
    }

    public function search(Request $request)
    {
        $query = Role::query()
            ->with('permissions')
            ->withCount(['permissions', 'users']);

        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
        }

        $roles = $query->orderBy('name')->paginate(10)->withQueryString();
        $allPermissions = Permission::orderBy('name')->get();

        return response()->json([
            'html' => view('pages.admin.roles.table', compact('roles', 'allPermissions'))->render(),
        ]);
    }

    public function updatePermissions(Request $request, Role $role)
    {
        try {
            $validated = $request->validate([
                'permissions' => ['nullable', 'array'],
                'permissions.*' => ['integer', 'exists:permissions,id'],
            ]);

            $permissionIds = $validated['permissions'] ?? [];

            $permissions = Permission::whereIn('id', $permissionIds)->get();

            $role->syncPermissions($permissions);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Permissions mises à jour avec succès.',
                ]);
            }

            return redirect()
                ->route('admin.roles.index')
                ->with('success', 'Permissions mises à jour avec succès.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }
    }
}
