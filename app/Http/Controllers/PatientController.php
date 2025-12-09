<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    /**
     * Display a listing of patients
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Patient::query();

        if ($user->role !== 'admin') {
            $query->where('primary_doctor_id', $user->id);
        }

        $patients = $query->paginate(15);

        return response()->json($patients);
    }

    /**
     * Store a newly created patient
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'dob'       => ['required', 'date', 'before:today'],
            'gender'    => ['nullable', 'in:male,female,other'],
            'phone'     => ['nullable', 'string', 'max:20', 'regex:/^[0-9\+\-\(\) ]+$/'],
            'email'     => ['nullable', 'email', 'max:255'],
            'diagnosis' => ['nullable', 'string', 'max:1000'],
            'notes'     => ['nullable', 'string', 'max:5000'],
        ]);

        $patient = Patient::create([
            'id'                => (string) Str::uuid(),
            'primary_doctor_id' => $user->id,
            ...$data,
        ]);

        return response()->json($patient, 201);
    }

    /**
     * Display a specific patient
     */
    public function show(Request $request, Patient $patient)
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->id !== $patient->primary_doctor_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($patient);
    }

    /**
     * Update a patient's information
     */
    public function update(Request $request, Patient $patient)
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->id !== $patient->primary_doctor_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name'      => ['sometimes', 'string', 'max:255'],
            'dob'       => ['sometimes', 'date', 'before:today'],
            'gender'    => ['sometimes', 'in:male,female,other'],
            'phone'     => ['sometimes', 'string', 'max:20', 'regex:/^[0-9\+\-\(\) ]+$/'],
            'email'     => ['sometimes', 'email', 'max:255'],
            'diagnosis' => ['sometimes', 'string', 'max:1000', 'nullable'],
            'notes'     => ['sometimes', 'string', 'max:5000', 'nullable'],
        ]);

        $patient->update($data);

        return response()->json($patient);
    }

    /**
     * Remove a patient record
     */
    public function destroy(Request $request, Patient $patient)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $patient->delete();

        return response()->json(null, 204);
    }
}