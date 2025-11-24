<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E Commerce Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="bg-dark text-center text-white py-3">
        <h1>E-Commerce</h1>
    </div>
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="d-flex justify-content-end p-0 mt-3">
                <a href="{{route('products.create') }}" class="btn btn-dark">Create</a>
            </div>
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">{{ session('success') }}</h4>
                    </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">{{ session('error') }}</h4>
                </div>
            @endif
            <div class="card p-0 mt-3">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4">Products</h4>
                </div>
                <div class="card-body shadow-lg">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th width="100">Status</th>
                                <th width="120" class="text-center" >Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($products->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center">No products available.</td>
                                </tr>
                            @else
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->sku }}</td>
                                        <td>₹{{ number_format($product->price, 2) }}</td>
                                        <td>
                                            @if ($product->image)
                                                <img class="rounded" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{
    $product->name }}" width="100" height="100">
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ ucfirst($product->status) }}</td>
                                        <td class="text-center">
                                            <a href="{{route('products.edit',$product->id)}}" class="btn btn-sm btn-primary mb-1">Edit</a>
                                            <form action="{{route('products.destroy',$product->id)}}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                        </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>