<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dern-Support</title>
    <link href="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css') }}" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-2">
        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="pull-left">
                    <h2> CRUD </h2>
                </div>
            </div>
        </div>
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
        <p>{{ $message }}</p>
        </div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <!-- <th>S.No</th> -->
                    <th>User Name</th>
                    <th>User Orders</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($userrs as $user)
                @if($user->role === 'user')
                    <tr>
                        <td>{{ $user->user_name }}</td>
                        <td>{{ $user->orders }}</td>
                    </tr>
                @endif
                @endforeach
            </tbody>
        </table>
        <?php 
        $id = trim($_SERVER['REQUEST_URI'],'/viewUsers?');
        ?>                                                                    
        <a class="btn btn-success" href="{{route('userrs.admin',$id)}}"> Back </a>

    </div>
</body>
</html>