<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Tbl_User;
use App\Tbl_Role;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * Dipanggil oleh Auth::routes() untuk GET /register.
     * Arahkan ke halaman choose role (satu halaman).
     */
    public function showRegistrationForm()
    {
        return view('Pages.Register.choose_role');
    }

    // Menampilkan halaman untuk memilih role
    public function chooseRole()
    {
        return view('Pages.Register.choose_role');
    }

    // Menampilkan form register untuk personal
    public function showPersonalForm()
    {
        return view('Pages.Register.personal_register');
    }

    // Menampilkan form register untuk agent
    public function showAgentForm()
    {
        return view('Pages.Register.agent_register');
    }

    // Menampilkan form register untuk company
    public function showCompanyForm()
    {
        return view('Pages.Register.company_register');
    }

    // Menampilkan form register untuk company
    public function showAdminForm()
    {
        return view('Pages.Register.admin_register');
    }

    // Registrasi user dengan role personal
    public function registerPersonal(Request $request)
    {
       // Validasi input
       $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'profession' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:tbl_user,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Generate ID unik
        $userId = strtoupper(Str::random(10));
        $role = Role::where('role_name', 'Personal')->first();

        // Buat user baru untuk role personal
        $user = Tbl_User::create([
            'user_id' => $userId,
            'user_name' => $request->full_name,
            'fullname' => $request->full_name,
            'address' => $request->address,
            'profession' => $request->profession,
            'phone_number' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // Hash password
            'role_id' => $role ? $role->role_id : null,
            'slug' => Str::slug($request->full_name, '-'),
        ]);

        // Login user setelah registrasi
        auth()->login($user);

        // Kirim email konfirmasi (opsional)
        Mail::send('emails.welcome', ['user' => $user], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Welcome to IDspeaker!');
        });

        // Redirect ke halaman home dengan notifikasi pop-up
        return redirect('Dashboard/EventControllers')->with('success', 'Personal registrasi berhasil! Email konfirmasi telah dikirim.');
    }

    // Registrasi user dengan role agent
    public function registerAgent(Request $request)
    {
        // Validasi input
        $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:tbl_user,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Generate ID unik
        $userId = strtoupper(Str::random(10));
        $role = Role::where('role_name', 'Agent')->first();

        // Buat user baru untuk role agent
        $user = Tbl_User::create([
            'user_id' => $userId,
            'user_name' => $request->full_name,
            'fullname' => $request->full_name,
            'address' => $request->address,
            'profession' => $request->profession,
            'phone_number' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // Hash password
            'role_id' => $role ? $role->role_id : null,
            'slug' => Str::slug($request->full_name, '-'),
        ]);

            // Login user setelah registrasi
            auth()->login($user);

            // Kirim email konfirmasi (opsional)
            Mail::send('emails.welcome', ['user' => $user], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Welcome to IDspeaker!');
            });

            // Redirect ke halaman home dengan notifikasi pop-up
            return redirect('/Dashboard/SpeakerControllers')->with('success', 'Agent registrasi berhasil! Email konfirmasi telah dikirim.');
        }

        // Registrasi user dengan role company
        public function registerCompany(Request $request)
        {
            // Validasi input
            $request->validate([
                'full_name' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'phone' => 'required|string|max:50',
                'email' => 'required|email|max:255|unique:tbl_user,email',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Generate ID unik
            $userId = strtoupper(Str::random(10));
            $role = Role::where('role_name', 'Company')->first();

            // Buat user baru untuk role company
            $user = Tbl_User::create([
                'user_id' => $userId,
                'user_name' => $request->full_name,
                'fullname' => $request->full_name,
                'address' => $request->address,
                'profession' => $request->profession,
                'phone_number' => $request->phone,
                'email' => $request->email,
                'password' => Hash::make($request->password),  // Hash password
                'role_id' => $role ? $role->role_id : null,
                'slug' => Str::slug($request->full_name, '-'),
            ]);

            // Login user setelah registrasi
            auth()->login($user);

            // Kirim email konfirmasi (opsional)
            Mail::send('emails.welcome', ['user' => $user], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Welcome to IDspeaker!');
            });

            // Redirect ke halaman home dengan notifikasi pop-up
            return redirect('Dashboard/SpeakerControllers')->with('success', 'Perusahaan registrasi berhasil! Email konfirmasi telah dikirim.');
        }

        // Registrasi user dengan role admin
        public function registerAdmin(Request $request)
        {
            // Validasi input
            $request->validate([
                'full_name' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'phone' => 'required|string|max:50',
                'email' => 'required|email|max:255|unique:tbl_user,email',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Generate ID unik
            $userId = strtoupper(Str::random(10));
            $role = Role::where('group_role', 'superadmin')->first();

            // Buat user baru untuk role admin
            $user = Tbl_User::create([
                'user_id' => $userId,
                'user_name' => $request->full_name,
                'fullname' => $request->full_name,
                'address' => $request->address,
                'profession' => $request->profession,
                'phone_number' => $request->phone,
                'email' => $request->email,
                'password' => Hash::make($request->password),  // Hash password
                'role_id' => $role ? $role->role_id : null,
                'slug' => Str::slug($request->full_name, '-'),
            ]);

            // Login user setelah registrasi
            auth()->login($user);

            // Kirim email konfirmasi (opsional)
            Mail::send('emails.welcome', ['user' => $user], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Welcome to IDspeaker!');
            });

            // Redirect ke halaman home dengan notifikasi pop-up
            return redirect('Dashboard/TopicControllers')->with('success', 'Admin registrasi berhasil! Email konfirmasi telah dikirim.');
        }

    public function registerUser(Request $request) {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:tbl_user,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
    
        if ($validator->fails()) {
            // Return errors in JSON format for AJAX
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Generate ID unik
        $userId = strtoupper(Str::random(10));
		$role = Role::where('group_role', 'user')->first();

        // Buat user baru untuk role personal
        $user = User::create([
            'user_id' => $userId,
            'user_name' => $request->full_name,
            'fullname' => $request->full_name,
            'phone_number' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // Hash password
            'role_id' => $role ? $role->role_id : null
        ]);

        // Login user setelah registrasi
        auth()->login($user);
        
        // Kirim email konfirmasi (opsional)
        Mail::send('emails.welcome', ['user' => $user], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Welcome to IDSpeaker!');
        });

        // Redirect ke halaman home dengan notifikasi pop-up
        return response()->json(['redirect' => route('user.profile')]);
    }
}
