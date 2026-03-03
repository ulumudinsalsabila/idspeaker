<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('Pages.Login.login');
    }

    /**
     * This function override authenticated function in AuthenticatesUsers
     * Where to redirect user after login with different group_role
     * Set your own redirect page after login here
    */
    protected function authenticated(Request $request, $user)
    {
        // Redirect based on role_name if it exists
        $roleName = $user->role->role_name ?? null;

        if ($roleName) {
            switch ($roleName) {
                case 'Admin':
                    return redirect('/Dashboard/TopicControllers');
                case 'Agent':
                    return redirect('/Dashboard/SpeakerControllers');
                case 'Company':
                    return redirect('/Dashboard/SpeakerControllers');
                case 'Personal':
                    return redirect('/Dashboard/EventControllers');
                default:
                    return redirect('/')->withErrors(['role' => 'Role not recognized']);
            }
        }

        // If group_role exists and is 'user', redirect to user profile
        if ($user->role && $user->role->group_role == 'user') {
            return redirect()->route('user.profile');
        }

        // Default redirection
        return redirect()->route('home');
    }
}
