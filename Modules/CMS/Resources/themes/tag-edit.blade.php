<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Tag</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-5 mt-5">
            <h1 class="mb-5 text-center">Edit Tag</h1> <h4 class="mb-5 text-center">{{$tag->name_en}}
                - {{$tag->name_fa}}</h4>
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
            @if(session()->has('success'))
                <div class="alert alert-success text-center" role="alert" dir="rtl">
                    <h5 class="text-success">{{session('success')}}</h5>
                </div>
            @endif
            <form action="{{route('cms.tags.update',$tag->id)}}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name_en" class="form-label">Name En</label>
                    <input type="text" name="name_en" id="name_en" class="form-control"
                           placeholder="Enter name_en here..." value="{{$tag->name_en}}">
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug </label>
                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Enter slug here..."
                           value="{{$tag->slug}}">
                </div>

                <div class="mb-3">
                    <label for="name_fa" class="form-label">Name Fa</label>
                    <input type="text" name="name_fa" id="name_fa" class="form-control"
                           placeholder="Enter name_fa here..." value="{{$tag->name_fa}}">
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea type="text" name="content" id="content" class="form-control"
                              placeholder="Enter content here...">{{$tag->content}}</textarea>
                </div>

                <div class="mb-3 form-check">
                    <label class="form-check-label" for="is_tech">Is tech?</label>
                    <input type="checkbox" class="form-check-input" id="is_tech" name="is_tech" value="true"
                           @if($tag->is_tech) checked="checked" @endif>
                </div>

                <div class="mb-3">
                    <select class="form-select" name="parent_id">
                        <option value="">Select Tag Parent</option>
                        @foreach($tags as $parent_tag)
                            <option value="{{$parent_tag->id}}"
                                    @if($tag->id == $parent_tag->id) selected @endif>{{$parent_tag->name_en}}
                                - {{$parent_tag->name_fa}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Update Tag</button>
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
