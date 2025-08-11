<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:employees.index'])->only(['index']);
        $this->middleware(['permission:employees.create'])->only(['create', 'store']);
        $this->middleware(['permission:employees.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:employees.delete'])->only(['destroy']);
    }

    public function index()
    {
        $employees = Employee::latest()->when(request()->q, function ($employees) {
            $employees = $employees->where('name', 'like', '%' . request()->q . '%');
        })->paginate(10);

        return view('admin.employee.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employee.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'image' => 'required|mimes:png,jpg, jpeg',
            'identification_number' => 'required|unique:employees',
            'gender' => 'required',
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'jobDesk' => 'required',
            'address' => 'required',
        ], [
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.'
        ]);

        $image = $request->file('image');
        $image->storeAs('employees', $image->hashName(), 'public');

        $employee = Employee::create([
            'name' => $request->input('name'),
            'image' => $image->hashName(),
            'identification_number' => $request->input('identification_number'),
            'gender' => $request->input('gender'),
            'phone' => $request->input('phone'),
            'jobDesk' => $request->input('jobDesk'),
            'address' => $request->input('address'),
        ]);

        if ($employee) {
            //redirect dengan pesan sukses
            return redirect()->route('admin.employee.index')->with(['success' => 'Data Berhasil Disimpan!']);
        } else {
            //redirect dengan pesan error
            return redirect()->route('admin.employee.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    public function edit(Employee $employee)
    {
        return view('admin.employee.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $this->validate($request, [
            'name' => 'required',
            'identification_number' => 'required|unique:employees,identification_number,' . $employee->id,
            'gender' => 'required',
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'jobDesk' => 'required',
            'address' => 'required',
        ]);

        $employee = Employee::findOrFail($employee->id);

        if ($request->file('image') == "") {
            $employee->update([
                'name' => $request->input('name'),
                'identification_number' => $request->input('identification_number'),
                'gender' => $request->input('gender'),
                'phone' => $request->input('phone'),
                'jobDesk' => $request->input('jobDesk'),
                'address' => $request->input('address'),
            ]);
        } else {
            Storage::disk('public')->delete('employees/' . basename($employee->image));
            $image = $request->file('image');
            $image->storeAs('employees', $image->hashName(), 'public');

            $employee->update([
                'name' => $request->input('name'),
                'image' => $image->hashName(),
                'identification_number' => $request->input('identification_number'),
                'gender' => $request->input('gender'),
                'phone' => $request->input('phone'),
                'jobDesk' => $request->input('jobDesk'),
                'address' => $request->input('address'),
            ]);
        }

        if ($employee) {
            //redirect dengan pesan sukses
            return redirect()->route('admin.employee.index')->with(['success' => 'Data Berhasil Diupdate!']);
        } else {
            //redirect dengan pesan error
            return redirect()->route('admin.employee.index')->with(['error' => 'Data Gagal Diupdate!']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $image = Storage::disk('public')->delete('employees/' . basename($employee->image));
        $employee->delete();

        if ($employee) {
            return response()->json([
                'status' => 'success'
            ]);
        } else {
            return response()->json([
                'status' => 'error'
            ]);
        }
    }
}
