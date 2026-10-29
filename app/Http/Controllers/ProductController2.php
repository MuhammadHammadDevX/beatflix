<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController2 extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search','');
        $abc = Video::query();
        if($search !== ''){
            $abc->where('name','LIKE',"%" . $search . "%");
        }
        $abc = $abc->get();
        return view('admin.show2', compact('abc','search'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $imagename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('prod'),$imagename);
        $abc = new Video;
        $abc->name = $request->name;
        $abc->Genre = $request->genre;
        $abc->Album = $request->album;
        $abc->Artist = $request->artist;
        $abc->Year = $request->year;
        $abc->language = $request->language;
        $abc->Music =  $imagename;
        $abc->save();
        return back()->withSuccess("prod created");
    }

    public function status($request)
    {
        $abc = Video::find($request);
        if($abc){
            if($abc->status){
                $abc->status = 0;
            }
            else{
                $abc->status = 1;
            }
            $abc->save();
        }
        return back();
    }
    public function cart(Request $request , $id){
        $uid  = Auth::user()->id;
        $cart = new Cart();
         $cart->user_id = $uid;
         $cart->prod_id = $id;
         $cart->qty = $request->qty;
         $cart->save();
         return back();
    }
public function cartdetail(){
    $prod = Cart::all();
    $products =[];
    foreach($prod as $carddetail){
        $id = $carddetail->prod_id;
        $product = Product2::find($id);
        $products[] = $product;

    }
    return view("cartdetail",compact("products"));
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $abc = Video::find($id);
        return view('admin.update2', compact('abc'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $abc = Video::find($id);
        if(isset($request->image)){
            $imagename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('prod'),$imagename);
            $abc->Music =  $imagename;
        }
        $abc->name = $request->name;
        $abc->Genre = $request->genre;
        $abc->Album = $request->album;
        $abc->Artist = $request->artist;
        $abc->Year = $request->year;
        $abc->language = $request->language;
        $abc->save();
        return redirect()->route("productshow2");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $abc = Video::find($id);
        $abc->delete();
        return back()->withSucess("product delete");

        
    }
}
