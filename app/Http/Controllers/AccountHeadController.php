<?php

namespace App\Http\Controllers;

use App\Models\AccountHead;
use Illuminate\Http\Request;

class AccountHeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $heads = AccountHead::all();
        return view('account_heads.index', compact('heads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('account_heads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            
            'name' => 'required|string|max:255',
            'code' => 'required|unique:account_heads',
            'parent_id' => 'nullable|exists:account_heads,id',
            'type' => 'required|string',
          
           
        ]);
        AccountHead::create($request->all());
        return redirect()->route('account-heads.index')->with('success', 'Account Head created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AccountHead $accountHead)
    {
        //
        return view('account_heads.show', compact('accountHead'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccountHead $accountHead)
    {
        //
        return view('account_heads.edit', compact('accountHead'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccountHead $accountHead)
    {
        //
        $request->validate([
            
            'name' => 'required|string|max:255',
            'code' => 'required|unique:account_heads,code,' . $accountHead->id,
             'parent_id' => 'nullable|exists:account_heads,id',
            'type' => 'required|string',
        ]);
        $accountHead->update($request->all());
        return redirect()->route('account-heads.index')->with('success', 'Account Head updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccountHead $accountHead)
    {
        //
        $accountHead->delete();
        return redirect()->route('account-heads.index')->with('success', 'Account Head deleted.');
    }
}
