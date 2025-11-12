<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        $hospitals = Hospital::all();

        if ($request->ajax()) {
            return response()->json($hospitals);
        } else {
            return view('hospitals.index', compact('hospitals'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hospitals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        Hospital::create($data);

        return redirect()->route('hospitals.index')->with('success', 'Rumah sakit berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hospital $hospital)
    {
        return view('hospitals.show', compact('hospital'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hospital $hospital)
    {
        return view('hospitals.edit', compact('hospital'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hospital $hospital)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $hospital->update($data);

        return redirect()->route('hospitals.index')->with('success', 'Rumah sakit berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Hospital $hospital)
    {
        $hospital->delete();

        if ($request->ajax()) {
            return response()->json(['status' => 'success']);
        }

        return redirect()->route('hospitals.index')->with('success', 'Rumah sakit berhasil dihapus');
    }
}
