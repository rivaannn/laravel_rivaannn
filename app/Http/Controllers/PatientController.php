<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $hospitals = Hospital::all();

        if ($request->ajax() && $request->has('hospital_id')) {
            $hospitalId = $request->get('hospital_id');
            $query = Patient::with('hospital');
            if (!empty($hospitalId)) {
                $query->where('hospital_id', $hospitalId);
            }
            return response()->json($query->get());
        }

        $patients = Patient::with('hospital')->paginate(15);
        return view('patients.index', compact('patients', 'hospitals'));
    }

    public function create()
    {
        $hospitals = Hospital::all();
        return view('patients.create', compact('hospitals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'hospital_id' => 'required|exists:hospitals,id',
        ]);

        Patient::create($data);
        return redirect()->route('patients.index')->with('success', 'Pasien berhasil dibuat');
    }

    public function edit(Patient $patient)
    {
        $hospitals = Hospital::all();
        return view('patients.edit', compact('patient', 'hospitals'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'hospital_id' => 'required|exists:hospitals,id',
        ]);

        $patient->update($data);
        return redirect()->route('patients.index')->with('success', 'Pasien berhasil diupdate');
    }

    public function destroy(Request $request, Patient $patient)
    {
        $patient->delete();
        if ($request->ajax()) {
            return response()->json(['status' => 'success']);
        }
        return redirect()->route('patients.index')->with('success', 'Pasien berhasil dihapus');
    }
}
