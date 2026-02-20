<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    // Display a listing of branches
    public function index()
    {
        // TODO: Fetch and return branches
        return view('backend.branch.index');
    }

    // Show the form for creating a new branch
    public function create()
    {
        return view('backend.branch.create');
    }

    // Store a newly created branch in storage
    public function store(Request $request)
    {
        // TODO: Validate and save branch
        return redirect()->route('branch.index');
    }

    // Display the specified branch
    public function show($id)
    {
        // TODO: Fetch and show branch details
        return view('backend.branch.show', compact('id'));
    }

    // Show the form for editing the specified branch
    public function edit($id)
    {
        // TODO: Fetch and show edit form
        return view('backend.branch.edit', compact('id'));
    }

    // Update the specified branch in storage
    public function update(Request $request, $id)
    {
        // TODO: Validate and update branch
        return redirect()->route('branch.index');
    }

    // Remove the specified branch from storage
    public function destroy($id)
    {
        // TODO: Delete branch
        return redirect()->route('branch.index');
    }
} 