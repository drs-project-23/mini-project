<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emp_summary = $this->employee_summary();

        return $emp_summary;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $field = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'gender' => 'required|string',
            'birthday' => 'required|date',
            'salary' => 'required|numeric'
        ]);

        $employee = Employee::create($field);

        return response()->json([
            'success' => true,
            'message' => "Employee added successfully!",
            'data' => $employee,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $employee,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $emp_gender = $request->emp_gender;
        $employee = Employee::findOrFail($request->id);

        $field = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'gender' => 'required|string',
            'birthday' => 'required|date',
            'salary' => 'required|numeric'
        ]);

        $employee->update($field);

        return response()->json([
            'success' => true,
            'message' => 'Employee updated!',
            'gender' => $emp_gender,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted!',
        ]);
    }

    private function employee_summary()
    {
        $gender_count = DB::table('employees')
            ->select('gender', DB::raw('COUNT(*) as total'))
            ->groupBy('gender')
            ->get();

        $gender_age = DB::table('employees')
            ->select(
                'gender',
                DB::raw("
                    SUM(CASE WHEN age BETWEEN 20 AND 25 THEN 1 ELSE 0 END) AS age_1,
                    SUM(CASE WHEN age BETWEEN 26 AND 30 THEN 1 ELSE 0 END) AS age_2,
                    SUM(CASE WHEN age BETWEEN 31 AND 35 THEN 1 ELSE 0 END) AS age_3,
                    SUM(CASE WHEN age >= 36 THEN 1 ELSE 0 END) AS age_4,
                    COUNT(*) AS total
                ")
            )
            ->fromSub(function ($query) {
                $query->select(
                    'gender',
                    DB::raw('TIMESTAMPDIFF(YEAR, birthday, CURDATE()) as age')
                )->from('employees');
            }, 'ages')
            ->groupBy('gender')
            ->get();

        $emp_salary = DB::table('employees')
            ->select('gender', DB::raw('SUM(salary) as total_salary'))
            ->groupBy('gender')
            ->get();

        $age_average = $gender_age->map(function ($row) {
            return [
                'gender' => $row->gender,
                'age_ave_1' => round(($row->age_1 / $row->total) * 100, 2),
                'age_ave_2' => round(($row->age_2 / $row->total) * 100, 2),
                'age_ave_3' => round(($row->age_3 / $row->total) * 100, 2),
                'age_ave_4'   => round(($row->age_4 / $row->total) * 100, 2),
            ];
        });

        $male = [];
        $female = [];
        $data = [];

        foreach ($gender_count as $key => $value) {
            if ($value->gender === 'male') {
                $male['gender'] = $value->gender;
                $male['total_emp'] = $value->total;
            } else {
                $female['gender'] = $value->gender;
                $female['total_emp'] = $value->total;
            }
        }

        foreach ($emp_salary as $key => $value) {
            if ($value->gender === 'male') {
                $male['total_salary'] = $value->total_salary;
            } else {
                $female['total_salary'] = $value->total_salary;
            }
        }

        foreach ($gender_age as $key => $value) {
            if ($value->gender === 'male') {
                $male['ages'] = $value;
            } else {
                $female['ages'] = $value;
            }
        }

        foreach ($age_average as $key => $value) {
            if ($value['gender'] === 'male') {
                $male['age_ave'] = $value;
            } else {
                $female['age_ave'] = $value;
            }
        }

        $data = array(
            $male,
            $female
        );

        return $data;
    }

    public function employee_gender(Request $request)
    {
        $gender = $request->gender;

        $emp = Employee::select(
            'id',
            'first_name',
            'last_name',
            'gender',
            'birthday',
            'salary'
        )->where("gender", $gender)->get();

        return response()->json([
            "success" => true,
            "data" => $emp

        ]);
    }
}
