<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-5 mt-5">
            <h1 class="mb-5 text-center">Create Category</h1>
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <h5 class="text-danger">fix errors and try again!</h5>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{route('cms.categories.store')}}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="name_en" class="form-label">Name En</label>
                    <input type="text" name="name_en" id="name_en" class="form-control"
                           placeholder="Enter name_en here...">
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug </label>
                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Enter slug here...">
                </div>

                <div class="mb-3">
                    <label for="name_fa" class="form-label">Name Fa</label>
                    <input type="text" name="name_fa" id="name_fa" class="form-control"
                           placeholder="Enter name_fa here...">
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea type="text" name="content" id="content" class="form-control"
                              placeholder="Enter content here..."></textarea>
                </div>

                <div class="mb-3 form-check">
                    <label class="form-check-label" for="is_tech">Is tech?</label>
                    <input type="checkbox" class="form-check-input" id="is_tech" name="is_tech" value="true">
                </div>

                <div class="mb-3">
                    <select class="form-select" name="parent_id">
                        <option value="" selected>Select Category Parent</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name_en}} - {{$category->name_fa}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>
</html>
