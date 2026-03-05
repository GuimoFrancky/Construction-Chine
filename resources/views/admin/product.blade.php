
<!DOCTYPE html>
<html lang="en">
  <head>
   
    @include('admin.css')

    <style type="text/css">
        .title{
            color:white; 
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

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

:root{
   --blue:#2980b9;
   --red:tomato;
   --orange:orange;
   --black:#333;
   --white:#fff;
   --bg-color:#eee;
   --dark-bg:rgba(0,0,0,.7);
   --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
   --border:.1rem solid #999;
}



/*.container{
   max-width: 1300px;
   margin:0 auto;
  padding-left: 25px;
  padding: 25px;
}*/

section{
   padding:2rem;
}

.row{
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  justify-content: space-around;
}
.col-2{
  flex-basis: 80%;
  min-width: 200px;
  margin-bottom: 30px;

}


.message{
   background-color: var(--blue);
   position: sticky;
   top:0; left:0;
   z-index: 10000;
   border-radius: .5rem;
   background-color: var(--white);
   padding:1.5rem 2rem;
   margin:0 auto;
   max-width: 1200px;
   display: flex;
   align-items: center;
   justify-content: space-between;
   gap:1.5rem;
}

.message span{
   font-size: 2rem;
   color:var(--black);
}

.message i{
   font-size: 2.5rem;
   color:var(--black);
   cursor: pointer;
}

.message i:hover{
   color:var(--red);
}



.add-product-form{
   max-width: 80rem;
   background-color: var(--bg-color);
   border-radius: .5rem;
   padding:1rem;
   margin-top: 2rem;
}

.add-product-form h3{
   font-size: 2.5rem;
   margin-bottom: 1rem;
   color:var(--black);
   text-transform: uppercase;
   text-align: center;
}

.add-product-form .box{
   text-transform: none;
   padding:1.2rem 1.4rem;
   font-size: 1.7rem;
   color:var(--black);
   border-radius: .5rem;
   background-color: var(--white);
   margin:1rem 0;
   width: 100%;
}

/*ADD PRODUCTS FOR man*/




    </style>

  </head>
  <body>
     
  @include('admin.sidebar')

      @include('admin.navbar')
        <!-- partial -->
    <div class="container-fluid page-body-wrapper">
        
        <div class="container" align="center">
          <h1 class="title">Add Product</h1>

          @if(session()->has('message'))

              <div class="alert alert-success">

                  <button type="button" class="close" data-dismiss="alert">X</button>

                    {{session()->get('message')}}

              </div>


          @endif


    <!--  <form action="{{url('uploadproduct')}}" method="post" enctype="multipart/form-data">

     @csrf

          <div class="form">
            <label>Product title</label>
            <input type="text" name="title" placeholder="Give a product title" required="">
          </div>

          <div class="form">
            <label>Product price</label>
            <input type="number" name="price" placeholder="Give a price to the product" required="">
          </div>

          <div class="form">
            <label>Product description</label>
            <input type="text" name="des" placeholder="Give a description" required="">
          </div>

          <div class="form">
            <label>Product quantity</label>
            <input type="number" name="quantity" placeholder="Give a quantity" required="">
          </div>

          <div class="form">
            <input type="file" name="file">
          </div>

          <div class="form">
            <input class="btn btn-success" type="submit" >
          </div>

    </form>

<div class="container"> -->

<section>

<div class="row">


    <form action="{{url('uploadproduct')}}" class="add-product-form col-2"  method="post" enctype="multipart/form-data">

     @csrf
               <h3>Add product</h3>

               <input type="text" name="title" placeholder="enter the product name" class="box" required>

               <input type="number" name="price" min="0" placeholder="enter the product price" class="box" required>

               <input type="file" name="image" accept="image/png, image/jpg, image/jpeg" class="box" required>

               <textarea class="box" placeholder="enter detail of product" name="description" required></textarea>

               <input type="submit" value="add the product" name="add_product_skin" class="btn btn-success">

        </form>
</div>

</section>




        </div>
    </div>
    @include('admin.js')
    <!-- End custom js for this page -->
  </body>
</html>