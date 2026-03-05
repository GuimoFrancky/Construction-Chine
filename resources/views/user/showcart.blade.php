<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<title>Renove Service</title>
<link rel="shortcut icon" href="assets/images/logo/IMG03.jpg" type="image/x-icon">
<!-- Bootstrap core CSS -->
<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<!--

TemplateMo 546 Sixteen Clothing

https://templatemo.com/tm-546-sixteen-clothing

-->

<!-- Additional CSS Files -->
<link rel="stylesheet" href="assets/css/fontawesome.css">
<link rel="stylesheet" href="assets/css/templatemo-sixteen.css">
<link rel="stylesheet" href="assets/css/owl.css">
<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css">
<link rel="stylesheet" href="assets/bootstrap/icons-1/font/bootstrap-icons.css">
</head>

<body>

<!-- ***** Preloader Start ***** -->
<div id="preloader">
    <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>  
<!-- ***** Preloader End ***** -->

<!-- Header -->
<header class="">
  <nav class="navbar navbar-expand-lg">
    <div class="container"> 
      <img src="assets/images/logo/IMG03.jpg" style="width:5%; height: 50px; border-radius: 100%; margin-right: 15px;" class="img-fluid logo" alt="">
      <a class="navbar-brand" href="index.html">
        <h2>Renove <em>Service</em></h2> 
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{url('/')}}">Home
              <span class="sr-only">(current)</span>
            </a>
          </li> 
          <li class="nav-item">
            <a class="nav-link" href="{{url('allproduct')}}">Our Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{url('about')}}">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{url('contact')}}">Contact Us</a>
          </li>
          

          <li class="nav-item">
          @if (Route::has('login'))
            <div class="hidden fixed top-0 right-0 px-0 py-0 sm:block">
                @auth

                 <li class="nav-item">
                   <a class="nav-link" href="{{url('showcart')}}">
                     <i class="bi bi-cart"></i>
                   Cart[{{$count}}]
                   </a>
                 </li>
                      <x-app-layout>

                      </x-app-layout> 
        
              
                @else
                <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Log in</a></li>

                    @if (Route::has('register'))
                    <li class="nav-item"><a href="{{ route('register') }}" class="ml-4 nav-link">Register</a></li>
                    @endif
                @endauth
            </div> 
        @endif
        </li>
        
        </ul>
      </div>
    </div>
  </nav>

  @if(session()->has('message'))

<div class="alert alert-success">

<button type="button" class="close" data-dismiss="alert">X</button>

  {{session()->get('message')}}

</div>


@endif

</header>
    <!-- Page Content -->
     
    <div style="padding: 100px;" align="center" class="table-responsive">

     <table class="table table-bordered">

     <tr style="background-color: gray;">
       <th style="padding:30px; font-size: 20px; color: white;">Product Name</th>
       <th style="padding:30px; font-size: 20px; color: white;">Quantity</th>
       <th style="padding:30px; font-size: 20px; color: white;">Price</th>
       <th style="padding:30px; font-size: 20px; color: white;">Total</th>
       <th style="padding:30px; font-size: 20px; color: white;">Action</th>
       
     </tr>

<form action="{{url('order')}}" method="post">
  @csrf
@php $totalPrice = 0; @endphp
@foreach($cart as $carts)

     <tr style="background-color:black;">

       <td style="padding:30px; color: white;">

        <input type="text" name="product[]" value="{{$carts->product_title}}" hidden>
                {{$carts->product_title}}  
       </td>

       <td style="padding:30px; color: white;">
        <input type="number" name="quantity[]" value="{{$carts->quantity}}" hidden>
        {{$carts->quantity}}
               <!-- <div class="input-group text-center mb-3" style="width:130px">
                  <button class="input-group-text decrement-btn">-</button>
                  <input type="number" value="{{$carts->quantity}}" min="1" class="form-control qty-input text-center" style="width:90px" name="quantity">
                  <button class="input-group-text increment-btn">+</button>
               </div> -->
        </td>

       <td style="padding:30px; color: white;">
        <input type="number" name="price[]" value="{{$carts->price}}" hidden>
               {{$carts->price}}
        </td>

        <td style="padding:30px; color: white;">
       
         <label class="total" name="total">${{ $carts->price * $carts->quantity }}</label> 
         @php
          
             $totalPrice += $carts->price * $carts->quantity  
            @endphp 
       </td>

       <td style="padding:30px; color: white;"><a class="btn btn-danger"href="{{url('delete',$carts->id)}}">Remove</a></td>

       
     </tr>

     @endforeach

     </table>
<!-- <br>
     <button class="btn btn-success">Comfirm Order</button> -->

     <div class="row">
      <div class="col-md-8 my-md-auto mt-3">
        <h4>
          Get the best deals & offers <a href="{{url('/')}}">Shop Now</a>
        </h4>
      </div>
      <div class="col-md-4 mt-3">
        <div class="shadow-sm bg-white p-3">
       
          <h4>Total:
            <span class="float-end">${{ $totalPrice }}</span>
          </h4>
          <hr>
          <button class="btn btn-warning w-100">Checkout</button>
          
        </div>
      </div>
     </div>

    </form>

    </div>





    

 

  
    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


    <!-- Additional Scripts -->
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/accordions.js"></script>


    <script language = "text/Javascript"> 
      cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
      function clearField(t){                   //declaring the array outside of the
      if(! cleared[t.id]){                      // function makes it static and global
          cleared[t.id] = 1;  // you could use true and false, but that's more typing
          t.value='';         // with more chance of typos
          t.style.color='#fff';
          }
      }
    </script>


<!-- cart -->

<!-- jQuery -->
  <script src="users/js/jquery.min.js"></script>
   <!-- popper -->
   <script src="users/js/popper.min.js"></script>
   <!-- bootstrap 4.1 -->
   <script src="users/js/bootstrap.min.js"></script>
   <!-- jQuery easing -->
   <script src="users/js/jquery.easing.1.3.js"></script>
  <!-- Waypoints -->
  <script src="users/js/jquery.waypoints.min.js"></script>
  <!-- Flexslider -->
  <script src="users/js/jquery.flexslider-min.js"></script>
  <!-- Owl carousel -->
  <script src="users/js/owl.carousel.min.js"></script>
  <!-- Magnific Popup -->
  <script src="users/js/jquery.magnific-popup.min.js"></script>
  <script src="users/js/magnific-popup-options.js"></script>
  <!-- Date Picker -->
  <script src="users/js/bootstrap-datepicker.js"></script>
  <!-- Stellar Parallax -->
  <script src="users/js/jquery.stellar.min.js"></script>
  <!-- Main -->
  <script src="users/js/main.js"></script>


  </body>

</html>
 