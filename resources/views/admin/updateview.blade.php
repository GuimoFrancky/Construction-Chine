
<!DOCTYPE html>
<html lang="en">
  <head>
   
   <base href="/public">

    @include('admin.css')

<style type="text/css">
        .title{
            padding-top: 25px; 
            font-size: 25px;
        }
        .form{
            padding: 15px;
        }
        label{
            display: inline-block;
            width: 200px;
        }
    </style>

  </head>
  <body>
     
  @include('admin.sidebar')

      @include('admin.navbar')
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
        
        <div class="container" align="center">
          <h1 class="title">Update Product</h1>

          @if(session()->has('message'))

              <div class="alert alert-success">

                  <button type="button" class="close" data-dismiss="alert">
                    x
                    </button>

                    {{session()->get('message')}}

              </div>


          @endif


          <form action="{{url('updateproduct',$data->id)}}" method="post" enctype="multipart/form-data">

@csrf

<div class="form">
       <label>Old Image</label>
       
       <img height="200" width="200" src="/productimage/{{$data->image}}">
     </div>


     <div class="form">
       <label>Product title</label>
       <input type="text" name="title" value="{{$data->title}}" required="title" style="color:black; ">
     </div>

     <div class="form">
       <label>Product price</label>
       <input type="number" name="price" value="{{$data->price}}" required="price" style="color:black; ">
     </div>

     <div class="form">
       <label>Product description</label>
       <input type="text" name="description" value="{{$data->description}}" required="description" style="color:black; ">
     </div>


     <div class="form">
       <label>Change The Image</label>
       <input type="file"
       value="{{$data->image}}" name="image">
     </div>

     <div class="form">
       <input class="btn btn-success" type="submit" >
     </div>

</form>






        </div>
    </div>
          
    @include('admin.js')
    <!-- End custom js for this page -->
  </body>
</html>