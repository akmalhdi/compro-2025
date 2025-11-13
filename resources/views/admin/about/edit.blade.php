@extends('admin.app')
@section('title', 'Update Data About')
@section('content')
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <h1>{{ $error }}</h1>
        @endforeach
    @endif

        <form action="{{ route('about-admin.update', $edit->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="row">
                <div class="col-sm-6 ">
                    <div class="mb-2">
                        <label for="" class="form-label">Image</label>
                        <input type="file" class="form-control" name="image">
                        <img width="120" src="{{asset('storage/' . $edit->image)}}" alt="">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{$edit->title}}">
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="mb-2">
                        <label for="" class="form-label">Description</label>
                        <textarea name="description" id="" cols="30" rows="5" class="form-control" style="height: 153px;">{{$edit->description}}</textarea>
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Features</label>
                        <input type="text" data-role="tagsinput" name="features" class="form-control" placeholder="Input feature" value="{{implode(',', $edit->features)}}">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-5 mb-2">
                <button type="submit" class="btn btn-info btn-sm me-2">Update</button>
                <a href="{{ route('about-admin.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </form>
@endsection
