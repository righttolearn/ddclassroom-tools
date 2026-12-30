<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubGrade\SubGradeRequest;
use App\Models\Country;
use App\Models\Grade;
use App\Models\SubGrade;
use App\Models\Year;
use Illuminate\Http\Request;

class SubGradeController extends Controller
{
    // Result list
    public function index(Request $request)
    {
        $query = SubGrade::query()->with('country:id,name');

        if ($request->name) {
            $name = $request->name;
            $query->where(function ($query) use ($name) {
            $query->whereAny(['name', 'fa_name', 'full_name', 'location', 'level'], 'like', "%$name%");
            });
        }

        if ($request->year) {
            $query->where('year', $request->year);
        }

        if ($request->country_id) {
            $query->where('country_id', $request->country_id);
        }

        $subGrades = $query->orderBy('year', 'desc')->paginate()->withQueryString();
        $grades = Grade::whereIsActive(true)->get();
        $countries = Country::whereIsActive(true)->orderBy('name')->get(['id', 'name']);
        $years = Year::all(['id', 'name']);

        return inertia('SubGrade/Index', [
            'subGrades' => $subGrades,
            'grades' => $grades,
            'countries' => $countries,
            'years' => $years,
        ]);
    }

    // Toggle result state
    public function toggleIsActive(Request $request)
    {
        SubGrade::where('id', $request->id)->update(['is_active' => $request->is_active]);

        return redirect('sub-grades');
    }

    // Store or update result
    public function store(SubGradeRequest $request)
    {
        $grade = Grade::find($request->grade_id);
        $fullName = $grade->name;
        if ($request->level) {
            $fullName .= " $request->level";
        }
        if ($request->location) {
            $fullName .= " ($request->location)";
        }

        $data = [
            'name' => $grade->name.' '.$request->level,
            'fa_name' => $request->fa_name ?: (($grade->fa_name ?: $grade->number).' '.$request->level),
            'full_name' => $fullName,
            'level' => $request->level,
            'location' => $request->location,
            'year' => $request->year,
            'grade_id' => $request->grade_id,
            'country_id' => $request->country_id,
            'is_active' => $request->is_active,
        ];

        $request->id ? SubGrade::where('id', $request->id)->update($data) : SubGrade::insert($data);

        return redirect('sub-grades');
    }

    // Delete result
    public function destroy(SubGrade $subGrade)
    {
        $subGrade->delete();

        return redirect('sub-grades');
    }
}
