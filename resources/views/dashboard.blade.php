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
            <div class="col-6 mb-3">
                <h1>Welcome {{ Auth::user()->name}} </h1>



                {{-- @cannot('isAdmin')
                <a href="#" class="btn btn-success">Author</a>
                @else
                <a href="#" class="btn btn-success">Admin Panel</a>
                @endcannot --}}

                {{-- 1 --}}


                {{-- @can('isAdmin')
                <a href="#" class="btn btn-success">Admin Panel</a>
                @else
                <a href="#" class="btn btn-success">Author</a>                
                @endcan --}}

                {{-- 2 --}}

                {{-- @if (Gate::allows('isAdmin'))
                <a href="#" class="btn btn-success">Admin Panel</a>                    
                @endif --}}

                <a href="#" class="btn btn-success">Admin Panel</a>
                <a href=" {{ route('profile.show', Auth::user()->id) }} " class="btn btn-primary">Profile</a>
                {{-- or --}}
                {{-- <a href=" {{ route('profile.show', Auth::id()) }} " class="btn btn-primary">Profile</a> --}}
                <a href=" {{ route('post.show', Auth::id()) }} " class="btn btn-warning">Post</a>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <a href=" {{ route('logout') }} " class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
