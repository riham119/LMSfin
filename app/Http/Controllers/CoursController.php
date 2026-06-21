<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CoursController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $level = $request->level;

        $courses = Course::with(['module', 'difficulty'])

            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })

            ->when($level, function ($query, $level) {
                $query->whereHas('difficulty', function ($q) use ($level) {
                    $q->where('levelName', $level);
                });
            })

            ->get();

        return view('cours', compact('courses'));
    }

    public function create() {}
    public function store(Request $request) {}
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}
