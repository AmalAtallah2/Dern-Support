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
                        <th>Service</th>
                        <th>Price</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->category_id }}</td>
                            <td>{{ $category->category_name }}</td>
                            <td>{{ $category->price }}</td>
                            <td>{{ $category->time }}</td>
                            <td>
                                <form action="{{ route('requests.store') }}" method="POST">
                                @csrf
                                <input type="hidden" value="{{$category->category_id}}" name="category_id">
                                <?php
                                    $id = trim($_SERVER['REQUEST_URI'], '/request?');
                                    echo '<input type="hidden" value="'.$id.'" name="id">';
                                ?>
                                <button type="submit" class="btn btn-primary">Request</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <?php
            $id = trim($_SERVER['REQUEST_URI'], '/request?');
        ?>
            <a class="btn btn-success" href="{{route('userrs.user',$id)}}"> Back </a>
        </div>
    </center>
    </body>
</html>