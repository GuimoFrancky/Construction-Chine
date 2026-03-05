<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Support\Facades\Auth;

use App\Models\Product;

use Illuminate\Http\Request;

use App\Models\Order;

use App\Models\Cart;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
  public function redirect()
  {

     $usertype=Auth::user()->usertype;

     if($usertype=='1')
     {

       return view('admin.home');
     }

     else{

        $data = product::paginate(12);

        $user=auth()->user();

        $count=cart::where('name',$user->name)->count();

        return view('user.home',compact('data','count'));
     }
  }




  public function index()
  {
     if(Auth::id())
     {
        
        return redirect('redirect');
     }

     else
     {
        $data = product::paginate(12);

        return view('user.home',compact('data'));
     }
    
  }




 public function search(Request $request)
 {
  $search=$request->search;

  if($search == '')
  {
     $user=auth()->user();

     $count=cart::where('name',$user->name)->count();
        
     $data=product::where('title','Like','%'.$search.'%')->get();

     $data = product::paginate(3);

     return view('user.home',compact('data','count'));
  }
  else{
   $user=auth()->user();

   $count=cart::where('name',$user->name)->count();

  $data=product::where('title','Like','%'.$search.'%')->get();

  return view('user.home',compact('data','count'));
 }
}



 public function addcart(Request $request, $id)
 {
   if(Auth::id())
   {
     $user=auth()->user();

     $product=product::find($id);

     $cart=new cart;

     $cart->name=$user->name;

     $cart->phone=$user->phone;

     $cart->address=$user->address;

     $cart->product_title=$product->title;

     $cart->price=$product->price;

     $cart->quantity=$request->quantity;

     $cart->save();


      return redirect()->back()->with('message','Product Added Successfully');
   }

   else

   {
     return redirect('register');
   }


 }


   
   public function showcart(Request $request)
   {
       $data=product::all();
       

     $user=auth()->user();

     $cart=cart::where('name', $user->name)->get();

     $count=cart::where('name',$user->name)->count();

     return view('user.showcart',compact('count','cart','data'));
   }





   public function deletecart($id)
   {
     $data=cart::find($id);

     $data->delete();

     return redirect()->back()->with('message','Product Deleted Successfully');
   }
 

   

   public function confirmorder(Request $request)
   {

     $user=auth()->user();

     $name=$user->name;

     $phone=$user->phone;

     $address=$user->address;


     foreach($request->product as $key=>$product) 
     {
          
          $order=new order;

          $order->product_name=$request->product[$key];

           $order->price=$request->price[$key];

            $order->quantity=$request->quantity[$key];

            $order->name=$name;

            $order->phone=$phone;

            $order->address=$address;

            $order->status='not delivered';

            $order->save();



     }

     DB::table('carts')->where('name',$name)->delete();
     return redirect()->back()->with('message','Product Ordered Successfully');

   }

   public function allproduct()
   {
       if (Auth::id()) {
           $data = product::all();

        $user=auth()->user();

        $count=cart::where('name',$user->name)->count();

        return view('user.allproduct',compact('data','count'));
       }
       else
       {
           $data = product::all();

           return view('user.allproduct',compact('data'));
       }
       
   }

   public function about()
   {
       if (Auth::id()) {
          $user=auth()->user();

        $count=cart::where('name',$user->name)->count();


        return view('user.about',compact('count'));
       }
       else
       {
           return view('user.about');
       }
        
   }

   public function contact()
   {
       if (Auth::id()) {
          $data = product::all();

        $user=auth()->user();

        $count=cart::where('name',$user->name)->count();


        return view('user.contact',compact('data','count'));
       }
       else
       {
          return view('user.contact');
        }


   }


       public function test($id)
       {

           if (Auth::id()) {
          $data= Product::find($id);

        $user=auth()->user();

        $count=cart::where('name',$user->name)->count();


        return view('user.test',['product'=>$data],compact('data','count'));
       }
          else
          {
            $data= Product::find($id);


           return view('user.test',['product'=>$data]);
          }

          
       }



}

