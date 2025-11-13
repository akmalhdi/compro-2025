@extends('admin.app')
@section('title', 'Update Data Instructor')
@section('content')
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <h1>{{ $error }}</h1>
        @endforeach
    @endif

        <form action="{{ route('instructor.update', $edit->id) }}" method="post" enctype="multipart/form-data">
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
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{$edit->name}}">
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="mb-2">
                        <label for="" class="form-label">Major</label>
                        <input type="text" name="major" class="form-control" value="{{$edit->major}}">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Social Media</label>
                        <input type="text" data-role="tagsinput" name="sosmed" class="form-control" placeholder="Input Sosial Media" value="{{implode(',', $edit->sosmed)}}">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Social Media URL</label>
                        <input type="url" data-role="tagsinput" name="sosmed_urls" class="form-control" placeholder="Input Sosial Media" value="{{implode(',', $edit->sosmed_urls)}}">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-5 mb-2">
                <button type="submit" class="btn btn-info btn-sm me-2">Update</button>
                <a href="{{ route('instructor.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </form>
@endsection
