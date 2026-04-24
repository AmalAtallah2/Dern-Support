<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Dern-Support</title>
        <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head>
    <style>
        .container{
            width: 400px;
            height: 300px;
            border: 1px solid ;
        }
        .form-control{
            width: 200px;
        }
    </style>
    <body>
    <center>
        <div class="container mt-2">
            <div class="row">
                <div class="col-lg-12 margin-tb">
                    <div class="pull-left mb-2">
                        <h2>Add Category</h2>
                    </div>
                </div>
            </div>

            @if(session('status'))
            <div class="alert alert-success mb-1 mt-1">
                {{ session('status') }}
            </div>
            @endif
            <?php 
            $id = trim($_SERVER['REQUEST_URI'],'/category?');
            ?>                                                        
            <form action="{{ route('categories.store',$id) }}" method="POST" enctype="multipart/form-data">
            @csrf
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                                
                            <label for="">Service Type:</label>
                            <select class="form-control" name="service_type" id="">
                                <option value="" disabled selected>Service Type</option>

                                <option value=""></option>
                                

                            </select>
                            <label for="">Category Name:</label>
                            <input type="text" name="category_name" class="form-control" placeholder="Category Name">
                            <label for="">Price:</label>
                            <input type="text" name="price" class="form-control" placeholder="Price">

                            @error('service_type')
                            <div class="alert alert-danger mt-1 mb-1">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success ml-3">Submit</button>

                    </div>
                </div>
            </form>

        </div>
    </center>
    </body>
</html>