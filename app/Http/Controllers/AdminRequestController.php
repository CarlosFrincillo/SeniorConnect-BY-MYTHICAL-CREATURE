<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    public function index()
    {
        $records = session('requests', []);
        $users = session('users', []);
        $announcements = session('announcements', []);

        $stats = [
            'seniors' => count(array_filter($users, fn($u) => ($u['role'] ?? 'senior') !== 'admin')),
            'pending' => count(array_filter($records, fn($r) => ($r['status'] ?? '') === 'Pending')),
            'approved' => count(array_filter($records, fn($r) => ($r['status'] ?? '') === 'Approved')),
            'appointments' => count(array_filter($records, fn($r) => ($r['assistance_type'] ?? '') === 'Appointments')),
        ];

        return view('admin.requests', compact('records', 'stats', 'announcements'));
    }

    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate(['status' => 'required|in:Pending,Approved,Rejected']);
        $records = session('requests', []);

        foreach ($records as $i => $record) {
            if ($record['id'] === $id) {
                $records[$i]['status'] = $data['status'];
                session()->put('requests', $records);
                return back()->with('success', 'Request status updated.');
            }
        }

        abort(404);
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'body' => 'required|string|max:500',
        ]);

        $announcements = session('announcements', []);
        array_unshift($announcements, $data + ['date' => date('M. d, Y')]);
        session()->put('announcements', $announcements);

        return back()->with('success', 'Announcement posted.');
    }
}