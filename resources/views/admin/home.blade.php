
<!DOCTYPE html>
<html lang="en">
  <head>


@include('admin.css')


  </head>
  <body>
    
      <!-- partial:partials/_sidebar.html -->


      @include('admin.sidebar');


        <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_navbar.html -->



       @include('admin.navbar');


        <!-- partial -->

        @include('admin.body')
                  <!-- partial:partials/_footer.html -->
          
    <!-- container-scroller -->
    @include('admin.js')
    <!-- End custom js for this page -->
  </body>
</html>