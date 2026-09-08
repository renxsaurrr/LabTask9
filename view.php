// ============================================================
// MIGRATION FILES
// ============================================================

// ------------------------------------------------------------
// database/migrations/2024_01_01_000000_create_products_table.php
// ------------------------------------------------------------
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};


// ============================================================
// MODEL FILES
// ============================================================

// ------------------------------------------------------------
// app/Models/Product.php
// ------------------------------------------------------------
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'quantity'];
}


// ============================================================
// CONTROLLER FILES
// ============================================================

// ------------------------------------------------------------
// app/Http/Controllers/ProductController.php
// ------------------------------------------------------------
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ (all)
    public function index()
    {
        $products = Product::orderBy('id')->get();
        return view('products.index', compact('products'));
    }

    // Show the "create" form
    public function create()
    {
        return view('products.create');
    }

    // CREATE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added.');
    }

    // Show the "edit" form
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // UPDATE
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    // DELETE
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}


// ============================================================
// ROUTE FILES
// ============================================================

// ------------------------------------------------------------
// routes/web.php
// ------------------------------------------------------------
<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::resource('products', ProductController::class);


// ============================================================
// VIEW FILES
// ============================================================

// ------------------------------------------------------------
// resources/views/layouts/app.blade.php
// ------------------------------------------------------------
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Manager</title>
</head>
<body>
    <div style="max-width: 700px; margin: 40px auto; font-family: sans-serif;">
        @if (session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @yield('content')
    </div>
</body>
</html>


// ------------------------------------------------------------
// resources/views/products/index.blade.php
// ------------------------------------------------------------
@extends('layouts.app')

@section('content')
    <h1>Products</h1>
    <a href="{{ route('products.create') }}">+ Add Product</a>

    <table border="1" cellpadding="8" style="width: 100%; margin-top: 15px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this product?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection


// ------------------------------------------------------------
// resources/views/products/create.blade.php
// ------------------------------------------------------------
@extends('layouts.app')

@section('content')
    <h1>Add Product</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <label>Name: <input type="text" name="name" value="{{ old('name') }}"></label><br><br>
        <label>Price: <input type="number" step="0.01" name="price" value="{{ old('price') }}"></label><br><br>
        <label>Quantity: <input type="number" name="quantity" value="{{ old('quantity') }}"></label><br><br>
        <button type="submit">Save</button>
    </form>

    <a href="{{ route('products.index') }}">Back to list</a>
@endsection


// ------------------------------------------------------------
// resources/views/products/edit.blade.php
// ------------------------------------------------------------
@extends('layouts.app')

@section('content')
    <h1>Edit Product</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Name: <input type="text" name="name" value="{{ old('name', $product->name) }}"></label><br><br>
        <label>Price: <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"></label><br><br>
        <label>Quantity: <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}"></label><br><br>
        <button type="submit">Update</button>
    </form>

    <a href="{{ route('products.index') }}">Back to list</a>
@endsection
