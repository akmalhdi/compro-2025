@extends('admin.app')
@section('title', 'Update Data')
@section('content')
<div class="table-responsive">
    <form action="{{route('category.update', $edit->id)}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row mb-2">
            <div class="col-sm-6 ">
                <label for="" class="form-label">Image</label>
                <input type="file" class="form-control mb-1" name="image">
                <img width="120"  src="{{asset('storage/' . $edit->image)}}" alt="">
            </div>

            <div class="col-sm-6">
                <div class="mb-2">
                    <label for="" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{$edit->title}}">
                </div>
                <div class="mb-2">
                    <label for="" class="form-label">Subtitle</label>
                    <input type="text" class="form-control" name="subtitle" value="{{$edit->subtitle}}">
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-5 mb-2">
            <button type="submit" class="btn btn-info btn-sm me-2">Update</button>
            <a href="{{route('category.index')}}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </form>
</div>
@endsection
