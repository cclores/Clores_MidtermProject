<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Food;

class AdminController extends Controller
{
    public function addfood()
    {

        return view('admin.addfood');

    }

    public function uploadfood(Request $request){

        $data= new Food;

        $data->title= $request->Title;
        
        $data->detail= $request->Details;

        $data->price= $request->Price;

        $image = $request->img;

        $filename = time().'.'.$image->GetClientOriginalExtension();

        $request->img->move('food_img',$filename);

        $data->image = 
        
        $data->save(); $filename;

        return redirect()->back();


    }
}
