<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
public function index(Request $request)
{
    // Sorting logic: default sorting by latest
    $sort = $request->query('sort', 'created_at');
    $order = $request->query('order', 'desc');

    // Query dengan pagination
    $users = User::with(['roles', 'profile', 'address'])
                ->orderBy($sort, $order)
                ->paginate(10)
                ->withQueryString(); // Memastikan sorting tetap ada saat pindah halaman

    $roles = Role::all();
    return view('superadmin.users.index', compact('users', 'roles'));
}

    /**
     * Menyimpan pengguna baru dan menetapkan role hak akses
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|exists:roles,name',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Create User
            $user = User::create([
                'name' => trim($request->name),
                'email' => trim($request->email),
                'password' => bcrypt($request->password),
            ]);

            // 2. Assign Role (Spatie)
            $user->assignRole($request->role);

            // 3. Create Empty Profile & Address
            UserProfile::create([
                'user_id' => $user->id,
            ]);

            Address::create([
                'user_id' => $user->id,
            ]);
        });

        return redirect()->back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,name',
        ]);

        DB::transaction(function () use ($request, $user) {
            // 1. Update User
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // 2. Update Role (Spatie)
            $user->syncRoles([$request->role]);

            // 3. Update Profil (Upsert)
            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['biodata_lengkap' => $request->biodata] // Contoh field
            );
        });

        return redirect()->back()->with('success', 'Profil dan Role user berhasil diperbarui.');
    }
}
