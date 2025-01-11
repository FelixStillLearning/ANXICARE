<?php

namespace App\Http\Controllers;

use App\Models\Psikolog;
use App\Models\User;
use App\Http\Requests\PsikologRequest;
use Illuminate\Http\Request;

class AdminPsikologController extends Controller
{
    public function index()
    {
        $psikologs = Psikolog::with('user')->get();
        return view('admin.psikologs.index', compact('psikologs'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.psikologs.create', compact('users'));
    }

    public function show()
    {
        //
    }

    public function store(PsikologRequest $request)
    {
        $validated = $request->validated();

        Psikolog::create($validated);

        return redirect()->route('admin.psikologs.index')->with('success', 'Psikolog created successfully.');
    }

    public function edit(Psikolog $psikolog)
    {
        $users = User::all();
        return view('admin.psikologs.edit', compact('psikolog', 'users'));
    }

    public function update(PsikologRequest $request, Psikolog $psikolog)
    {
        $validated = $request->validated();

        $psikolog->update($validated);

        return redirect()->route('admin.psikologs.index')->with('success', 'Psikolog updated successfully.');
    }

    public function destroy(Psikolog $psikolog)
    {
        $psikolog->delete();

        return redirect()->route('admin.psikologs.index')->with('success', 'Psikolog deleted successfully.');
    }
}