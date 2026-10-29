<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
//     /**
//      * Display a listing of the resource.
//      */
//     public function index(Request $request)
//     {
//         $search = $request->input('search','');
//         $abc = Comment::query();
//         if($search !== ''){
//             $abc->where('name','LIKE',"%" . $search . "%");
//         }
//         $abc = $abc->get();
//         return view('admin.show', compact('abc','search'));
        
//     }

    /**
     * Show the form for creating a new resource.
     */
  
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $abc = new Comment;
        $abc->name = $request->name;
        $abc->musicname = $request->musicname;
        // $abc->music = $request->music;
        $abc->rating = $request->rating;
        $abc->comment = $request->comment;
        $abc->save();
        
        return back()->with('success', 'Thanks for your Comment!');
    }
    
    public function destroy(string $id)
    {
        $abc = Comment::find($id);
        $abc->delete();
        return back()->withSucess("Comment delete");
    }
    // public function status($request)
    // {
    //     $abc = Comment::find($request);
    //     if($abc){
    //         if($abc->status){
    //             $abc->status = 0;
    //         }
    //         else{
    //             $abc->status = 1;
    //         }
    //         $abc->save();
    //     }
    //     return back();
    // }
    // public function cart(Request $request , $id){
    //     $uid  = Auth::user()->id;
    //     $cart = new Cart();
    //      $cart->user_id = $uid;
    //      $cart->prod_id = $id;
    //      $cart->qty = $request->qty;
    //      $cart->save();
    //      return back();
    // }
// public function cartdetail(){
//     $prod = Cart::all();
//     $Comments =[];
//     foreach($prod as $carddetail){
//         $id = $carddetail->prod_id;
//         $Comment = Comment::find($id);
//         $Comments[] = $Comment;

//     }
//     return view("cartdetail",compact("Comments"));
// }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
        
    // }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     $abc = Comment::find($id);
    //     return view('admin.update', compact('abc'));
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $abc = Comment::find($id);
    //     if(isset($request->image)){
    //         $imagename = time() . '.' . $request->image->extension();
    //         $request->image->move(public_path('prod'),$imagename);
    //         $abc->Music =  $imagename;
    //     }
    //     $abc->name = $request->name;
    //     $abc->Genre = $request->genre;
    //     $abc->Album = $request->album;
    //     $abc->Artist = $request->artist;
    //     $abc->Year = $request->year;
    //     $abc->language = $request->language;
    //     $abc->save();
    //     return redirect()->route("Commentshow");
    // }

    /**
     * Remove the specified resource from storage.
     */
 

        
 }

