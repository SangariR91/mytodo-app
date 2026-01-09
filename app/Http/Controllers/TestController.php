<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    // Show all tasks
    public function index()
    {
        $tests = Test::all();
        return view('tests.index', compact('tests'));
    }

    // Store new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Test::create($request->all());

        return redirect()->back();
    }

    // Delete task
    public function destroy($id)
    {
        Test::destroy($id);
        return redirect()->back();
    }
}
