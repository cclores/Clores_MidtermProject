<!DOCTYPE html>
<html>
  <head> 
    
    @include('admin.css')

    <style>
        label{
            display:inline-block;
            width: 200px;       
            color: white;   
        }

        .div_deg{
            padding: 10px
        }

    </style>

  </head>
  <body>
        @include('admin.header')
        @include('admin.sidebar')


      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            
            <form action="{{url('uploadfood')}}"  method="post"
            enctype="multipart/form-data">

            @csrf 
            
                <div class="div_deg">
                    
                    <label for="">Food Title</label>
                    <input type="text" name="Title" required>

                </div>

                <div class="div_deg">
                    
                    <label for="">Food Details</label>
                    <textarea name="Details" cols="50" rows="5" required>
                    </textarea>

                </div>

                <div class="div_deg">
                    
                    <label for="">Food Price</label>
                    <input type="text" name="Price" required>

                </div>

                <div class="div_deg">
                    
                    <label for="">Image</label>
                    <input type="file" name="img" required>

                </div>

                <div class="div_deg">
                    
                    <input type="submit" name="Add Food" class="btn btn-warning">

                </div>


            </form>

          </div>
      </div>
    </div>
      @include('admin.js')
  </body>
</html>