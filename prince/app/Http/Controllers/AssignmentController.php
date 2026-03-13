<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tracker;

class AssignmentController extends Controller
{
    public function create() {
        return view('create');
    }

    public function store(Request $request) {
        tracker::create([
            'name'=>$request->name,
            'title'=>$request->title,
            'status'=>$request->status,
        ]);
        return redirect('/');
    }

    public function index() {
        $trackers = tracker::all();
        return view('welcome', compact('trackers'));
    }

    public function edit($id) {
        $tracker = tracker::findOrFail($id); 
        return view('edit', compact('tracker'));
    }

    public function update(Request $request, $id) {
    $tracker = tracker::findOrFail($id);
    $tracker->update([
        'name' => $request->name,
        'title' => $request->title,
        'status' => $request->status,
    ]);
    return redirect('/');
    }

    public function destroy($id) {
        $tracker = tracker::findOrFail($id);
        $tracker->delete();
        return redirect('/');
    }
}
