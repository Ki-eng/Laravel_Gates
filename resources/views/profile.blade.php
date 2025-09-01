<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-5">
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>PROFILE</h3>
                        <div class="card-body">
                         <table class="table">
                            <tr>
                                <td>Name : </td>
                                <td> {{ $user->name }} </td>
                            </tr>
                            <tr>
                                <td>Email : </td>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <td>Age : </td>
                                <td>{{ $user->age }}</td>
                            </tr>
                            <tr>
                                <td>Role : </td>
                                <td>{{ $user->role }}</td>
                            </tr>                            
                         </table>
                         <a href=" {{ route('dashboard') }} " class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
