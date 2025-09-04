<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $pageTitle = 'قائمة الأدوار';
        $roles = Role::with('permissions')->paginate(10);
        return view('admin.roles.index', compact('pageTitle', 'roles'));
    }

   public function create(Request $request)
{
    $permissions = Permission::all();
    if ($request->ajax()) {
        return view('admin.roles.partials.add_form', compact('permissions'))->render();
    }

    $pageTitle = 'إضافة دور جديد';
return redirect()->route('role.index')->withNotify($notify);
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array'
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'admin']);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        $notify[] = ['success', 'تمت إضافة الدور بنجاح'];
return redirect()->route('role.index')->withNotify($notify);
    }

   public function edit(Request $request, $id)
{
    $role = Role::findOrFail($id);
    $permissions = Permission::all();

    if ($request->ajax()) {
        return view('admin.roles.partials.edit_form', compact('role','permissions'))->render();
    }

    $pageTitle = 'تعديل دور';
    return view('role.edit', compact('pageTitle', 'role','permissions'));
}

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
            'permissions' => 'array'
        ]);

        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        $notify[] = ['success', 'تم تعديل الدور بنجاح'];
return redirect()->route('admin.role.index')->withNotify($notify);
    }
}
