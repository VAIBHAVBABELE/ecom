<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $products=product::orderBy('created_at','desc')->paginate(10);
        return view('products.index',['products'=>$products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator=validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'sku'=>'required|string|max:100|unique:products,sku',
            'price'=>'required|numeric|min:0',
            'image'=>'nullable|image|mimes:jpeg,png,PNG,jpg,gif,svg|max:2048',
            'status'=>'required|in:active,inactive',
        ]);
        if ($validator->fails()) {
            return redirect(route('products.create'))->withErrors($validator)->withInput();
        }

        $product=new product();
        $product->name=$request->input('name');
        $product->sku=$request->input('sku');
        $product->price=$request->input('price');
        if ($request->hasFile('image')) {
            $imageName=time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/products'),$imageName);
            $product->image=$imageName;
        }
        $product->status=$request->status;
        $product->save();
        return redirect()->route('products.index')->with('success','Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {   
        $product=product::findOrFail($id);
        return view('products.edit',['product'=>$product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id,Request $request)
    {
        //
        $product=product::findOrFail($id);
        $oldImage=$product->image;
        $validator=validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'sku'=>'required|string|max:100|unique:products,sku.'.$product->id,
            'price'=>'required|numeric|min:0',
            'image'=>'nullable|image|mimes:jpeg,png,PNG,jpg,gif,svg|max:2048',
            'status'=>'required|in:active,inactive',
        ]);
        if ($validator->fails()) {
            return redirect(route('products.edit',$product->id))->withErrors($validator)->withInput();
        }

        
        $product->name=$request->input('name');
        $product->sku=$request->input('sku');
        $product->price=$request->input('price');
        if ($request->hasFile('image')) {
            if($oldImage !=null && File::exists(public_path('uploads/products/'.$oldImage))){
                File::delete(public_path('uploads/products/'.$oldImage));
            }

            $imageName=time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/products'),$imageName);
            $product->image=$imageName;
        }
        $product->status=$request->status;
        $product->save();
        return redirect()->route('products.index')->with('success','Product updated successfully.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $product=product::findOrFail($id);
        if ($product->image !=null && File::exists(public_path('uploads/products/'.$product->image))) {
            File::delete(public_path('uploads/products/'.$product->image));
        }
        $product->delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully.');    

    }
}
