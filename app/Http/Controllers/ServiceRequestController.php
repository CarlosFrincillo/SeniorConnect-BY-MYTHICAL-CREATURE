<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'full_name' => 'required|string|max:100',
            'senior_id' => 'required|string|max:50',
            'assistance_type' => 'required|in:Food,Medical,Educational,Appointments,Complaint,Record Update',
            'contact_number' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'reason' => 'required|string|min:5|max:1000',
        ]);
    }

    private function findPendingIndex(array $records, string $id): int
    {
        foreach ($records as $i => $record) {
            if ($record['id'] === $id) {
                abort_unless(
                    $record['email'] === session('logged_user.email') && $record['status'] === 'Pending',
                    403
                );
                return $i;
            }
        }
        abort(404);
    }

    public function index()
    {
        $myRequests = array_values(array_filter(
            session('requests', []),
            fn($r) => $r['email'] === session('logged_user.email')
        ));

        return view('requests.index', compact('myRequests'));
    }

    public function create()
    {
        return view('requests.create');
    }

    public function store(Request $request)
    {
        $records = session('requests', []);
        $records[] = $this->validateRequest($request) + [
            'id' => uniqid(),
            'email' => session('logged_user.email'),
            'status' => 'Pending',
            'date' => date('M. d, Y'),
        ];

        session()->put('requests', $records);

        return redirect()->route('requests.index')->with('success', 'Request submitted.');
    }

    public function edit($id)
    {
        $records = session('requests', []);
        return view('requests.edit', ['record' => $records[$this->findPendingIndex($records, $id)]]);
    }

    public function update(Request $request, $id)
    {
        $records = session('requests', []);
        $i = $this->findPendingIndex($records, $id);
        $records[$i] = array_merge($records[$i], $this->validateRequest($request));
        session()->put('requests', $records);

        return redirect()->route('requests.index')->with('success', 'Request updated.');
    }

    public function destroy($id)
    {
        $records = session('requests', []);
        unset($records[$this->findPendingIndex($records, $id)]);
        session()->put('requests', array_values($records));

        return redirect()->route('requests.index')->with('success', 'Request deleted.');
    }
}