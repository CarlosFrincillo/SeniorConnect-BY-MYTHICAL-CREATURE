<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ServiceRequest;
use App\Models\Announcement;

class AdminRequestController extends Controller
{
    public function index()
    {
        $records = ServiceRequest::with('user')->latest()->get();
        $announcements = Announcement::latest()->get();

        $stats = [
            'seniors'      => User::where('role', '!=', 'admin')->count(),
            'pending'      => ServiceRequest::where('status', 'Pending')->count(),
            'approved'     => ServiceRequest::where('status', 'Approved')->count(),
            'appointments' => ServiceRequest::where('category', 'Appointments')->count(),
        ];

        return view('admin.requests', compact('records', 'stats', 'announcements'));
    }

    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,In Progress,Approved,Completed,Rejected',
        ]);

        $record = ServiceRequest::findOrFail($id);
        $record->update(['status' => $data['status']]);

        return back()->with('success', 'Request status updated.');
    }

    public function storeAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'body'       => 'required|string|max:500',
            'category'   => 'nullable|string|max:100',
            'event_date' => 'nullable|date',
        ]);

        Announcement::create([
            'title'      => $validated['title'],
            'content'    => $validated['body'],
            'category'   => $validated['category'] ?? 'General',
            'event_date' => $validated['event_date'] ?? null,
            'is_active'  => true,
        ]);

        return back()->with('success', 'Announcement published!');
    }

    public function destroyAnnouncement($index)
    {
        Announcement::findOrFail($index)->delete();

        return back()->with('success', 'Announcement deleted.');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.accounts', compact('users'));
    }

    public function announcements()
    {
        $announcements = Announcement::latest()->get();
        return view('admin.announcements', compact('announcements'));
    }
}
