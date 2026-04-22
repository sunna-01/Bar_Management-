<?php

namespace App\Http\Controllers;

use App\Models\Packaging;
use App\Models\Product;
use Illuminate\Http\Request;

class PackagingController extends Controller
{
    public function index()
    {
        $packagings = Packaging::all();
        return view('packagings.index', compact('packagings'));
    }

    public function create()
    {
        return view('packagings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:packagings',
            'unit_per_pack' => 'required|integer|min:1',
        ]);

        Packaging::create($request->all());

        return redirect()->route('packagings.index')
            ->with('success', 'Conditionnement ajouté avec succès !');
    }

    public function edit(Packaging $packaging)
    {
        return view('packagings.edit', compact('packaging'));
    }

    public function update(Request $request, Packaging $packaging)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:packagings,name,' . $packaging->id,
            'unit_per_pack' => 'required|integer|min:1',
        ]);

        $packaging->update($request->all());

        return redirect()->route('packagings.index')
            ->with('success', 'Conditionnement modifié avec succès !');
    }

    public function destroy(Packaging $packaging)
    {
        // Vérifier si le conditionnement est utilisé par un produit
        $used = Product::where('packaging_id', $packaging->id)->count();
        
        if ($used > 0) {
            return redirect()->route('packagings.index')
                ->with('error', 'Impossible de supprimer : ce conditionnement est utilisé par ' . $used . ' produit(s).');
        }

        $packaging->delete();

        return redirect()->route('packagings.index')
            ->with('success', 'Conditionnement supprimé avec succès !');
    }
}