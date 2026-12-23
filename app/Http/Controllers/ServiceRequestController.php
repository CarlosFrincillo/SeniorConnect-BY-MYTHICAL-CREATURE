<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;

class ServiceRequestController extends Controller
{
    private function findPendingRequest($id)
    {
        $record = ServiceRequest::findOrFail($id);
        abort_unless((int) $record->user_id === (int) session('logged_user.id'), 403);
        abort_unless($record->status === 'Pending', 403);

        return $record;
    }

    public function index()
    {
        $myRequests = ServiceRequest::where('user_id', session('logged_user.id'))
            ->latest()
            ->get();

        return view('requests.index', compact('myRequests'));
    }
    public function create()
    {
        return view('requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'       => 'required|string|max:100',
            'senior_id'       => 'required|string|max:50',
            'assistance_type' => 'required|in:Food,Medical,Educational,Appointments',
            'contact_number'  => 'required|string|max:30',
            'address'         => 'required|string|max:255',
            'reason'          => 'required|string|min:5|max:1000',
        ]);

        ServiceRequest::create([
            'user_id'     => session('logged_user.id'),
            'title'       => $data['assistance_type'] . ' Request - ' . $data['full_name'],
            'category'    => $data['assistance_type'],
            'location'    => $data['address'],
            'description' => $data['reason'] . ' (Senior ID: ' . $data['senior_id'] . ' | Contact: ' . $data['contact_number'] . ')',
            'priority'    => 'Moderate',
            'status'      => 'Pending',
        ]);

        return redirect()->route('requests.index')
            ->with('success', 'Assistance request successfully submitted.');
    }

    public function edit($id)
{
    $row = $this->findPendingRequest($id);

    // Split "Assistance Type Request - Full Name"
    $fullName = '';
    if (str_contains($row->title, ' Request - ')) {
        $parts = explode(' Request - ', $row->title, 2);
        $fullName = $parts[1] ?? '';
    } else {
        $fullName = $row->title;
    }

    // Split "Reason (Senior ID: xxx | Contact: xxx)"
    $reason = $row->description;
    $seniorId = '';
    $contactNumber = '';

    if (preg_match('/^(.*)\s*\(Senior ID:\s*(.*?)\s*\|\s*Contact:\s*(.*?)\)$/', $row->description, $matches)) {
        $reason = trim($matches[1]);
        $seniorId = trim($matches[2]);
        $contactNumber = trim($matches[3]);
    }

    $record = [
        'id'              => $row->id,
        'full_name'       => $fullName,
        'senior_id'       => $seniorId,
        'assistance_type' => $row->category,
        'contact_number'  => $contactNumber,
        'address'         => $row->location,
        'reason'          => $reason,
    ];

    return view('requests.edit', compact('record'));
}

   public function update(Request $request, $id)
{
    $record = $this->findPendingRequest($id);
    $data = $request->validate([
        'full_name'       => 'required|string|max:100',
        'senior_id'       => 'required|string|max:50',
        'assistance_type' => 'required|in:Food,Medical,Educational,Appointments,Complaint,Record Update',
        'contact_number'  => 'required|string|max:30',
        'address'         => 'required|string|max:255',
        'reason'          => 'required|string|min:5|max:1000',
    ]);

    $record->update([
        'title'       => $data['assistance_type'] . ' Request - ' . $data['full_name'],
        'category'    => $data['assistance_type'],
        'location'    => $data['address'],
        'description' => $data['reason'] . ' (Senior ID: ' . $data['senior_id'] . ' | Contact: ' . $data['contact_number'] . ')',
    ]);

    return redirect()->route('requests.index')
        ->with('success', 'Request successfully updated.');
}
    public function destroy($id)
    {
        $record = $this->findPendingRequest($id);
        $record->delete();

        return redirect()->route('requests.index')
            ->with('success', 'Request successfully deleted.');
    }
}
