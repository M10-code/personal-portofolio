<?php
    
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RoleController extends Controller
{
 
    public function index(Request $request): View
    {
        $roles = Role::orderBy('id','DESC')->paginate(5);
        return view('backend.role.index', compact('roles'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

  
    public function create(): View
    {
        $permission = Permission::all();
        return view('backend.role.create', compact('permission'));
    }

  
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permission' => 'required|array',
        ]);

        $permissionsID = array_map('intval', $request->input('permission'));

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($permissionsID);

        return redirect()->route('roles.index')
            ->with('success','Role created successfully');
    }

   
    public function show($id): View
    {
        // $role = Role::findOrFail($id);
        // $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
        //     ->where("role_has_permissions.role_id",$id)
        //     ->get();

        // return view('backend.role.show', compact('role','rolePermissions'));
    }

    
    public function edit($id): View
    {
        $role = Role::findOrFail($id);
        $permission = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('backend.role.edit', compact('role','permission','rolePermissions'));
    }

   
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required',
            'permission' => 'required|array',
        ]);

        $role = Role::findOrFail($id);
        $role->update(['name' => $request->input('name')]);

        $permissionsID = array_map('intval', $request->input('permission'));
        $role->syncPermissions($permissionsID);

        return redirect()->route('roles.index')
            ->with('success','Role updated successfully');
    }

   
    public function destroy($id): RedirectResponse
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success','Role deleted successfully');
    }
}
