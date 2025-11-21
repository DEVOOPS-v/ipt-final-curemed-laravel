<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index() {
        $doctors = Doctor::all();
        return view('doctors.index', compact('doctors'));
    }

    public function create() {
        return view('doctors.create');
    }

    public function store(Request $request) {
        $request->validate([
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email|unique:doctors',
            'phone'=>'nullable',
            'specialty'=>'nullable'
        ]);
        Doctor::create($request->all());
        return redirect()->route('doctors.index')->with('success','Doctor added.');
    }

    public function edit(Doctor $doctor) {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor) {
        $request->validate([
            'first_name'=>'required',
            'last_name'=>'required',
            'email'=>'required|email|unique:doctors,email,'.$doctor->id,
            'phone'=>'nullable',
            'specialty'=>'nullable'
        ]);
        $doctor->update($request->all());
        return redirect()->route('doctors.index')->with('success','Doctor updated.');
    }

    public function destroy(Doctor $doctor) {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success','Doctor deleted.');
    }


}