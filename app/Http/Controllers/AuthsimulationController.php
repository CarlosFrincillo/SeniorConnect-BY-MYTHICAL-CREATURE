<?php

namespace App\Http\Controllers;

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
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        if (strtolower($data['email']) === 'admin@example.test') {
            return back()->withErrors(['email' => 'This email is reserved.'])->withInput();
        }

        $users = session('users', []);
        if (collect($users)->contains('email', $data['email'])) {
            return back()->withErrors(['email' => 'Email already registered.'])->withInput();
        }

        $users[] = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'senior',
            'senior_id' => $request->input('senior_id', ''),
            'contact' => $request->input('contact', ''),
            'address' => $request->input('address', ''),
        ];

        session()->put('users', $users);

        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }

    public function loginForm()
    {
        $users = session('users', []);
        if (!collect($users)->contains('email', 'admin@example.test')) {
            $users[] = [
                'name' => 'Administrator',
                'email' => 'admin@example.test',
                'password' => Hash::make('LabAdmin123!'),
                'role' => 'admin',
            ];
            session()->put('users', $users);
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        foreach (session('users', []) as $user) {
            if ($user['email'] === $data['email'] && Hash::check($data['password'], $user['password'])) {
                $request->session()->regenerate();
                session()->put('logged_user', array_diff_key($user, ['password' => '']));
                return redirect()->route('dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function dashboard()
    {
        $user = session('logged_user');
        if (($user['role'] ?? 'senior') === 'admin') {
            return redirect()->route('admin.requests.index');
        }

        $myRecords = array_filter(session('requests', []), fn($r) => $r['email'] === $user['email']);
        $total = count($myRecords);
        $pending = count(array_filter($myRecords, fn($r) => ($r['status'] ?? '') === 'Pending'));
        $approved = count(array_filter($myRecords, fn($r) => ($r['status'] ?? '') === 'Approved'));
        $announcements = session('announcements', []);

        return view('dashboard', compact('user', 'total', 'pending', 'approved', 'announcements'));
    }

    public function profile()
    {
        return view('profile', ['user' => session('logged_user')]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'senior_id' => 'nullable|string|max:50',
            'contact' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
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
        $request->session()->forget('logged_user');
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have logged out.');
    }
}