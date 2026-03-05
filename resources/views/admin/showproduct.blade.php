
<!DOCTYPE html>
<html lang="en">
  <head>
   
    @include('admin.css')


  </head>
  <body>
     
  @include('admin.sidebar')

      @include('admin.navbar')
        <!-- partial -->
        <div style="padding-bottom: 30px ;" class="container-fluid page-body-wrapper">
        
           <div class="container" align="center">
              

@if(session()->has('message'))

              <div class="alert alert-success">

                  <button type="button" class="close" data-dismiss="alert">
                    x
                    </button>

                    {{session()->get('message')}}

              </div>


          @endif



           <table >

             <tr style="background-color: grey;">
                <td style="padding: 50px;">Title</td>
                <td style="padding: 50px;">Price</td>
                <td style="padding: 50px;">Description</td>
                <td style="padding: 50px;">Image</td>
                <td style="padding: 50px;">Update</td>
                <td style="padding: 50px;">Delete</td>

             </tr>

             @foreach($data as $product)

             <tr align= "center"; style="background-color: black; ">


                <td>{{$product->title}}</td>
                <td>{{$product->price}}</td>
                <td>{{$product->description}}</td>
                <td>
                  <img height="100" width="100px" src="/productimage/{{$product->image}}">
                </td>
                <td>
                  <a class="btn btn-primary" href="{{url('updateview',$product->id)}}">Update</a>
                </td>
                <td>
                  <a class="btn btn-danger" onclick="return confirm('Are You Sure')" href="{{url('deleteproduct',$product->id)}}">Delete</a>
                </td>


             </tr>


             @endforeach
           </table>

            </div>
        </div>
    @include('admin.js')
    <!-- End custom js for this page -->
  </body>
</html>