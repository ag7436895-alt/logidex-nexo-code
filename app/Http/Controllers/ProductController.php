<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name', 
            'type' => 'required|string', 
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ], [
            'name.unique' => '¡Oye! Este producto ya está registrado en el inventario.'
        ]);

        $data = $request->all();
        // Nota: Si aún no configuras el login de usuarios, puedes comentar estas dos líneas por ahora
         $data['created_by'] = Auth::id(); 
         $data['updated_by'] = Auth::id();

        Product::create($data);

        return back()->with('success', 'Producto registrado. ¡Listo para agregar otro!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $id,
            'type' => 'required|string', 
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->all();
         $data['updated_by'] = Auth::id(); // Comentar si no hay login aún

        $product->update($data);

        return redirect('/productos')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return back()->with('success', '¡Producto eliminado correctamente!');
    }
}