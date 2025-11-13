@extends('admin.app')
@section('title', 'Add Data Category')
@section('content')
    @if($errors->any())
        @foreach ($errors->all() as $error)
            <h1>{{$error}}</h1>
        @endforeach
    @endif

<div class="table-responsive">
    <form action="{{route('category.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row mb-2">
            <div class="col-sm-6 ">
                <label for="" class="form-label">Image</label>
                <input type="file" class="form-control" name="image">
            </div>

            <div class="col-sm-6">
                <div class="mb-2">
                    <label for="" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control">
                </div>
                <div class="mb-2">
                    <label for="" class="form-label">Subtitle</label>
                    <input type="text" class="form-control" name="subtitle">
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-5 mb-2">
            <button type="submit" class="btn btn-info btn-sm me-2">Submit</button>
            <a href="{{route('category.index')}}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </form>
</div>
@endsection
