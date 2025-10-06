<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller {
    public function index(){
        
         return response()->json(Product::all());
         }
    public function store(Request $r){ $p = Product::create($r->all()); return response()->json($p,201); }
    public function show($id){ return Product::with('category')->findOrFail($id); }
    public function update(Request $r,$id){ $p = Product::findOrFail($id); $p->update($r->all()); return $p; }
    public function destroy($id){ Product::findOrFail($id)->delete(); return response()->json(null,204); }

    public function search($q){
        $products = Product::where('name','like',"%{$q}%")
            ->orWhere('description','like',"%{$q}%")
            ->with('category')->get();
        return response()->json($products);
    }

    public function byCategory($id){
        $products = Product::where('category_id',$id)->with('category')->get();
        return response()->json($products);
    }
}
