<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css') }}" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/style/login.css') }}">
    <title>Dern-Support</title>
</head>
<body>
    <div class="container mt-2">
            <div class="row">
                <div class="col-lg-12 margin-tb">
                    <div class="pull-left mb-2">
                        <h2>Login</h2>
                    </div>
                    <div class="pull-right">
                        <a class="btn btn-primary" href="{{asset('/')}}"> Back</a>
                    </div>
                </div>
            </div>
            <form action="{{ route('userrs.login') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Email:</strong>
                            <input type="email" name="email" class="form-control" placeholder="User Email">
                            @error('email')
                            <div class="alert alert-danger mt-1 mb-1">{{ $message
                            }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Password:</strong>
                            <input type="password" name="password" class="form-control" placeholder="User password">
                            @error('password')
                            <div class="alert alert-danger mt-1 mb-1">{{ $message
                            }}</div>
                            @enderror
                        </div>
                    </div>
                </div><br>
                <button type="submit" class="btn btn-primary ml-3">Submit</button>
            </form>
            <hr>
            <h6 class="text"><a href="{{asset('register')}}">Create new account?</a></h6>
        </div>
        <script>
            var msg = '{{Session::get('alert')}}';
            var exist = '{{Session::has('alert')}}';
            if(exist){
            alert(msg);
            }
        </script>
</body>
</html>