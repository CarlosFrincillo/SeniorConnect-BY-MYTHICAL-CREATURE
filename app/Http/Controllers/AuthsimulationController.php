<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ServiceRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthSimulationController extends Controller
{
    public function registrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (strtolower($data['email']) === 'admin@example.test') {
            return back()->withErrors(['email' => 'Reserved email.'])
                ->withInput($request->only('name', 'email'));
        }

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'senior',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful!');
    }

    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        $request->session()->put('logged_user', [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ]);

        return redirect()->route('dashboard');
    }

    public function dashboard(Request $request)
{
    $user = session('logged_user');
    $query = ServiceRequest::query();

    if (($user['role'] ?? 'senior') !== 'admin') {
        $query->where('user_id', $user['id']);
    }

    $total = (clone $query)->count();
    $pending = (clone $query)->where('status', 'Pending')->count();
    $inProgress = (clone $query)->where('status', 'In Progress')->count();
    $completed = (clone $query)->whereIn('status', ['Completed', 'Approved'])->count();
    $announcements = Announcement::latest()->get();

    return view('dashboard', compact(
        'user', 'total', 'pending', 'inProgress', 'completed', 'announcements'
    ));
}

   public function announcements()
{
    $announcements = Announcement::latest()->get();

    return view('admin.announcements', compact('announcements'));
}

    public function profile()
    {
        return view('profile', ['user' => session('logged_user')]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'senior_id' => 'nullable|string|max:50',
            'contact'   => 'nullable|string|max:30',
            'address'   => 'nullable|string|max:255',
        ]);

        $loggedUser = array_merge(session('logged_user'), $data);
        $users = session('users', []);

        foreach ($users as $i => $user) {
            if ($user['email'] === $loggedUser['email']) {
                $users[$i] = array_merge($user, $data);
                break;
            }
        }

        session()->put('users', $users);
        session()->put('logged_user', $loggedUser);

        return back()->with('success', 'Record updated.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out.');
    }
}
