@extends('admin.app')
@section('title', 'Add Data Instructor')
@section('content')
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <h1>{{ $error }}</h1>
        @endforeach
    @endif

        <form action="{{ route('instructor.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-sm-6 ">
                    <div class="mb-2">
                        <label for="" class="form-label">Image</label>
                        <input type="file" class="form-control" name="image">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Social Media URL</label>
                        <input type="url" data-role="tagsinput" name="sosmed_urls" class="form-control" placeholder="Input Sosial Media">
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="mb-2">
                        <label for="" class="form-label">Major</label>
                        <input type="text" name="major" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Social Media</label>
                        <input type="text" data-role="tagsinput" name="sosmed" class="form-control" placeholder="Input Sosial Media">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-5 mb-2">
                <button type="submit" class="btn btn-info btn-sm me-2">Submit</button>
                <a href="{{ route('instructor.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </form>
@endsection
