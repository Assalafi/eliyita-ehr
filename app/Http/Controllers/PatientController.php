<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use App\Models\Encounter;

class PatientController extends Controller
{
    public function search(Request $request)
    {
        $facilityId = Auth::user()->facility_id;
        $query = $request->get('q');
        $patients = collect();
        
        if ($query && strlen($query) >= 2) {
            $patients = Patient::where('facility_id', $facilityId)
                ->search($query)
                ->limit(20)
                ->get();
        }

        return view('receptionist.patients.search', compact('patients', 'query'));
    }

    public function show(Patient $patient)
    {
        $patient->load(['encounters.consultations']);
        return view('receptionist.patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('receptionist.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'fullname'       => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string|max:500',
            'city'           => 'nullable|string|max:100',
            'state'          => 'nullable|string|max:100',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'occupation'     => 'nullable|string|max:255',
        ]);

        $patient->update($request->only([
            'fullname', 'phone', 'email', 'address', 'city', 'state',
            'emergency_contact_name', 'emergency_contact_phone', 'occupation',
        ]));

        return redirect()->route('receptionist.patients.show', $patient)
            ->with('success', 'Patient updated successfully.');
    }
}
