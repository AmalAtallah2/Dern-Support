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
            <h1>Are you sure you want to logout your account?</h1><br>
            <?php 
            $id = trim($_SERVER['REQUEST_URI'],'/ask?');
            ?>                                            
            <form action="{{ route('userrs.destroy',$id) }}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
                <a class="btn btn-success" href="{{ route('userrs.admin',$id) }}"> Back</a>

            </form>


        </div>
    </center>
    </body>
</html>