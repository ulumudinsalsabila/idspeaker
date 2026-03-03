<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\ActivityLog;
use Validator;


class Users extends Controller
{
    /**
     * Show the middleware dashboard Super-Admin.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function __construct()
    {
        // Access controlled by route middleware (customRole:Admin)
        // $this->middleware(['auth','role_or_permission:Super-Admin|edit articles']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = User::query()->with('roles');

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($qry) use ($q) {
                $qry->where('fullname', 'like', "%{$q}%")
                    ->orWhere('user_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone_number', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $roleId = $request->get('role');
            $query->whereHas('roles', function ($q) use ($roleId) {
                $q->where('id', $roleId);
            });
        }

        if ($request->get('export') === 'csv') {
            return $this->exportUsersCsv($query->orderBy('created_at', 'desc')->get());
        }

        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $Users = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        $Roles = \Spatie\Permission\Models\Role::all();
        return view('Dashboard.Users.index', compact('Users', 'perPageOptions', 'perPage', 'Roles'));
    }

    protected function exportUsersCsv($users)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="users-' . date('Y-m-d') . '.csv"',
        ];
        $callback = function () use ($users) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, [__('No.'), __('Name'), __('Email'), __('Phone'), __('Roles'), __('Created')]);
            foreach ($users as $i => $u) {
                fputcsv($out, [
                    $i + 1,
                    $u->fullname ?? $u->user_name,
                    $u->email,
                    $u->phone_number ?? '',
                    $u->roles->pluck('name')->implode(', '),
                    $u->created_at ? $u->created_at->format('Y-m-d H:i') : '',
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
        // GET Roles
        $Roles = Role::all();
        // GET dashboardRoles create
        return view('Dashboard.Users.create',compact('Roles'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */ 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|regex:/^[A-Za-z0-9\s]+$/',
            'email' => 'required|email|max:100',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->route('Users.create')
                ->withErrors($validator)
                ->withInput();
        }

        $user_id = 'U' . strtoupper(substr(uniqid(), -8));
        $user = User::create([
            'user_id' => $user_id,
            'user_name' => $request->name,
            'fullname' => $request->name,
            'phone_number' => $request->Phone ?? null,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'slug' => Str::slug($request->name) . '-' . substr($user_id, -4),
            'user_img' => $request->user_img ?? null,
        ]);

        $Roles = $request['roles'] ?? [];
        if (!empty($Roles)) {
            foreach ($Roles as $role) {
                $role_r = Role::where('id', '=', $role)->firstOrFail();
                $user->assignRole($role_r);
            }
        }

        ActivityLog::log('created', 'user', $user->user_id, $user->fullname ?? $user->user_name);
        return redirect()->route('Users.index')
            ->with('success', 'User Store successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  string  $id  user_id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $User = User::findOrFail($id);
        $Roles = Role::all();
        return view('Dashboard.Users.edit', compact('User', 'Roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $id  user_id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $User = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->route('Users.edit', ['User' => $id])
                ->withErrors($validator)
                ->withInput();
        }

        $User->user_name = $request->input('name', $User->user_name);
        $User->fullname = $request->input('name', $User->fullname);
        $User->email = $request->input('email');
        $User->phone_number = $request->input('Phone');
        $User->password = Hash::make($request->password);
        if ($request->filled('user_img')) {
            $User->user_img = $request->input('user_img');
        }
        $User->save();

        $Roles = $request['roles'] ?? [];
        if (!empty($Roles)) {
            $User->roles()->sync($Roles);
        } else {
            $User->roles()->detach();
        }

        ActivityLog::log('updated', 'user', $User->user_id, $User->fullname ?? $User->user_name);
        return redirect()->route('Users.index')
            ->with('success', 'User Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $User = User::findOrFail($id);
        $name = $User->fullname ?? $User->user_name;
        ActivityLog::log('deleted', 'user', $User->user_id, $name);
        $User->delete();
        return back()->with('Delete', 'User deleted successfully');
    }
}
