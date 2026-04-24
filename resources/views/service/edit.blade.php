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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td>{{ $service->service_id }}</td>
                            <td>{{ $service->service_type }}</td>
                            <td>{{ $service->service_description }}</td>

                            <td>
                                <a class="btn btn-success" href='{{route('services.edit', $service->service_id)}}'> Edit</a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </center>
    </body>
</html>