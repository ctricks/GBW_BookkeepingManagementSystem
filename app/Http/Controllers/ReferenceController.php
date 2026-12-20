<?php

namespace App\Http\Controllers;

use App\Models\Reference;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReferenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Reference::orderBy('id','DESC')->get();
        return view('admin.reference.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.reference.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'class' => ['required', 'string'],
            'module' => ['required', 'string'],
            'description' => ['required', 'string']
        ]);
        $reference = Reference::create([
            'Class' => $request->class,
            'Module' => $request->module,
            'Description' =>$request->description,
        ]);
        return redirect()->route('admin.reference.index')->with('success','User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reference $reference)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $reference = Reference::where('id',decrypt($id))->first();
        return view('admin.reference.edit',compact('reference'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reference $reference)
    {
        //
        $request->validate([
            'class' => ['required', 'string'],
            'module' => ['required', 'string'],
            'description' => ['required', 'string']
        ]); 
        $reference = Reference::find($request->id);
        $reference->class = $request->class;
        $reference->module = $request->module;
        $reference->description = $request->description;
        $reference->save();
        return redirect()->route('admin.reference.index')->with('success','Reference updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        Reference::where('id',decrypt($id))->delete();
        return redirect()->back()->with('success','Reference deleted successfully.');
    }
}
