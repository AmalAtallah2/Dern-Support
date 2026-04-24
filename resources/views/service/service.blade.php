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
            @if ($message = Session::get('success'))
            <div class="alert alert-success">
            <p>{{ $message }}</p>
            </div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Service Type</th>
                        <th>Service Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td>{{ $service->service_id }}</td>
                            <td>{{ $service->service_type }}</td>
                            <td>{{ $service->service_description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <?php 
            $id = trim($_SERVER['REQUEST_URI'],'/service?');
            ?>                                            
            <a class="btn btn-success" href="{{ route('userrs.admin',$id) }}"> Back </a>
            <a class="btn btn-success" href="{{ route('services.addService',$id) }}"> Add Service</a>
        </div>

    </center>
    </body>
</html>