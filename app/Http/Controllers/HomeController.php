<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Video;
use App\Models\User;
use App\Models\Comment;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $role = auth()->user()->is_admin;
        if($role==1){
            return view("admin.home");
        }

        else{
            $data = Product::all();
            $data = Product::where("status",1)->get();
            $abc = Comment::all();
            // dd($data);
            return view("index", compact('data','abc'));
        }
        // return view('home');
    }

    public function addprod(){
        return view('admin.add');
        return back()->with('success', 'Music Added!');    }

    public function addprod2(){
        return view('admin.add2');
        return back()->with('success', 'music Added!');
    }
    
    public function music(Request $request){
        // $data = Product::all();
        $xyz = Comment::all();
        $search = $request->input('search','');
        $data = Product::query();
        if($search !== ''){
            $data->where('name','LIKE',"%" . $search . "%");
        }
            $data = $data->get()->where("status",1);
            // $data = Product::->get();

        return view('music', compact("data","xyz",'search'));
        
    }

    public function video(Request $request){
       // $data = Product::all();
       $xyz = Comment::all();
       $search = $request->input('search','');
       $data = Video::query();
       if($search !== ''){
           $data->where('name','LIKE',"%" . $search . "%");
       }
           $data = $data->get()->where("status",1);
           // $data = Product::->get();

       return view('video', compact("data","xyz",'search'));
    }

    public function event(){
        return view('event');
    }
    public function contact(){
        return view('contact');
    }

    public function user(Request $request){
        $search = $request->input('search','');
        $abc = User::query();
        if($search !== ''){
            $abc->where('name','LIKE',"%" . $search . "%");
        }
            $abc = $abc->get();
        return view('admin.Users', compact('abc','search'));
        
       
    }

    public function audiocomment(Request $request){
        $search = $request->input('search','');
        $abc = Comment::query();
        if($search !== ''){
            $abc->where('musicname','LIKE',"%" . $search . "%");
        }
            $abc = $abc->get();
        return view('admin.commentuser', compact('abc','search'));
        
       
    }
    // public function showprod(){
    //     return view('admin.show');
    // }
}
