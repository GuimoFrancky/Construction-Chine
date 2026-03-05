<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 

use App\Models\Product;

use App\Models\Order;

use App\Models\Deals;


class AdminController extends Controller
{
    public function product()
    {
        return view('admin.product');
    }

    public function uploadproduct(Request $request)
    {
        $data=new product;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('productimage',$imagename);


        $data->image=$imagename;

        $data->title=$request->title;

        $data->price=$request->price;

        $data->description=$request->description;


        $data->save();

        return redirect()->back()->with('message','Product Added Successfully');

    }

    public function deals(Request $request)
    {
        $main=new deals;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('productimage',$imagename);


        $main->image=$imagename;

        $main->title=$request->title;

        $main->price=$request->price;

        $main->description=$request->description;


        $main->save();

        return redirect()->back()->with('message','Deal Added Successfully');

    }


    public function showproduct()
    {
        $data=product::all();

        return view('admin.showproduct', compact('data'));
    }


    public function deleteproduct($id)
    {
        $data=product::find($id);

        $data->delete();

        return redirect()->back()->with('message','Product Deleted Successfully');

    }

     public function updateview($id)
    {
        $data=product::find($id);

        return view('admin.updateview', compact('data'));
    }

    public function updateproduct(Request $request, $id)
    {
        $data=product::find($id);

        $image=$request->image;

        if ($image) {
        

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('productimage',$imagename);

        $data->image=$imagename;
        

        }


        $data->title=$request->title;

        $data->price=$request->price;

        $data->description=$request->description;


        $data->save();

        return redirect()->back()->with('message','Product updated Successfully');


    }


    public function showorder()
    {
        $order=order::all();

        return view('admin.showorder', compact('order'));
    }


    public function updatestatus($id)
    {
        $order=order::find($id);

        $order->status='delivered';

        $order->save();

        return redirect()->back();
    }
}
