<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-8">
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>POSTS</h3>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <tr>
                                    <th>Id</th>
                                    <th>TITLE</th>
                                    <th>DESCRIPTION</th>
                                    <th>UPDATE</th>
                                    <th>DELETE</th>
                                </tr>
                                @foreach ($posts as $post )
                                <tr>
                                    <td> {{ $post->id }} </td>
                                    <td> {{ $post->title }} </td>
                                    <td> {{ $post->description }} </td>
                                    <td> <a href=" {{ route('update.post', $post->id)}} " class="btn btn-success"> Update</a> </td>
                                    <td> <a href="" class="btn btn-danger">Delete</a> </td>
                                </tr>
                                @endforeach                                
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