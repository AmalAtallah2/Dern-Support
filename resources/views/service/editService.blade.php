<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Dern-Support</title>
        <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head>
    <body>
    <center>
        <div class="container mt-2">
            <div class="row">
                <div class="col-lg-12 margin-tb">
                    <div class="pull-left mb-2">
                        <h2>Edit Service</h2>
                    </div>
                </div>
            </div>

            @if(session('status'))
            <div class="alert alert-success mb-1 mt-1">
                {{ session('status') }}
            </div>
            @endif

            <form action="{{ route('services.update',$service->service_id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label for="">Service Type:</label>
                            <input type="text" name="service_type" value="{{ $service->service_type }}" class="form-control">
                            <label for="">Service Description:</label>
                            <input type="text" name="service_description" value="{{ $service->service_description}}" class="form-control">

                            @error('name')
                            <div class="alert alert-danger mt-1 mb-1">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <?php 
                        $id = trim($_SERVER['REQUEST_URI'],'/editService?');
                        ?>                                                                    
                        <a class="btn btn-success" href="{{route('userrs.admin',$id)}}"> Back </a>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary ml-3">Submit</button>
            </form>
        </div>
    </center>
    </body>
</html>