<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = Shoe::orderBy('id', 'asc')->paginate(10);

        return view('Shoe.index', compact('shoes'));
    }

    public function create()
    {
        return view('Shoe.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'category'    => 'required|string|max:255',
            'size'        => 'required|numeric',
            'color'       => 'required|string|max:100',
            'stock'       => 'required|integer|min:0',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Shoe::create($request->all());

        return redirect()->route('Shoe.index')->with('success', 'Shoe added successfully.');
    }


   public function edit(Shoe $Shoe)
    {
        return view('Shoe.edit', ['shoe' => $Shoe]);
    }

    public function update(Request $request, Shoe $Shoe)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'category'    => 'required|string|max:255',
            'size'        => 'required|numeric',
            'color'       => 'required|string|max:100',
            'stock'       => 'required|integer|min:0',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $Shoe->update($request->all());

        return redirect()->route('Shoe.index')->with('success', 'Shoe updated successfully.');
    }

    public function destroy(Shoe $Shoe)
    {
        $Shoe->delete();

        return redirect()->route('Shoe.index')->with('success', 'Shoe deleted.');
    }

}