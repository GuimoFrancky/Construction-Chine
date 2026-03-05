<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

<title>Renove Service</title>

<!-- Bootstrap core CSS -->
<link rel="shortcut icon" href="assets/images/logo/IMG03.jpg" type="image/x-icon">
<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/bootstrap/icon/font/bootstrap-icons.css">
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
          <li class="nav-item active">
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
    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4>new arrivals</h4>
              <h2>Renove Service products</h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="latest-products">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Latest Products</h2>
              <a href="products.html">view all products <i class="fa fa-angle-right"></i></a>

              <form action="{{url('search')}}" class="form-inline" style="float: right; padding: 10px;">

               @csrf

                   <input type="search"  class="form-control" placeholder="search" name="search" >

                   <input  type="submit" value="Search" class="btn btn-success" style="color: black">
              </form>


            </div>
          </div> 

          @foreach($data as $product)

          <div class="col-md-4">
            <div class="product-item">
              <a href="{{url('test',$product->id)}}"><img style=" height: 300px; width: 150; color: black;" src="/productimage/{{$product->image}}" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>{{$product->title}}</h4></a>
                <h6>${{$product->price}}</h6>
                <p>{{$product->description}}</p>


                <form action="{{url('addcart', $product->id)}}" method="post">

                  @csrf

                  <input type="number" value="1" min="1" class="form-control" style="width:90px" name="quantity">

                  <br>
                  
                  <input type="submit" class="btn btn-primary" value="Add Cart" style="color: black">

                </form>
                
              </div>
            </div>
          </div>


          @endforeach


          @if(method_exists($data,'links'))

               <div class="d-flex justify-content-center">

                 {!! $data->links() !!}

                </div>

            @endif

        </div>
      </div>
    </div>


    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
            <p>Copyright &copy; Grim Corp Tech., Ltd.
            
            - Design: <a rel="nofollow noopener" href="" target="_blank">Grim Corp</a></p>
            </div>
          </div>
        </div>
      </div>
    </footer>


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


  </body>

</html>
