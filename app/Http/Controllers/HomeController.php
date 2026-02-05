<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        $meals=Meal::paginate(3);
        return view('home',compact('meals'));
    }
    // public function search(Request $request){
    //     $searchText=$request->searchText;
    //     $meals=Meal::where('name','like','%'.$searchText.'%')->get();
    //     return view('search',compact('searchText','meals'));
    // }
    public function search(Request $request){
        $searchText=$request->searchText;
        $meals=Meal::where('name','like','%'.$searchText.'%');
        return view('search',compact('searchText','meals'));
    }
}
