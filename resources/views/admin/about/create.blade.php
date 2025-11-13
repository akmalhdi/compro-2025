@extends('admin.app')
@section('title', 'Add Data About')
@section('content')
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <h1>{{ $error }}</h1>
        @endforeach
    @endif

        <form action="{{ route('about-admin.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-sm-6 ">
                    <div class="mb-2">
                        <label for="" class="form-label">Image</label>
                        <input type="file" class="form-control" name="image">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Features</label>
                        <input type="text" data-role="tagsinput" name="features" class="form-control" placeholder="Input feature">
                    </div>
                </div>

                <div class="col-sm-6">
                    <label for="" class="form-label">Description</label>
                    <textarea name="description" id="" cols="30" rows="5" class="form-control"></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-5 mb-2">
                <button type="submit" class="btn btn-info btn-sm me-2">Submit</button>
                <a href="{{ route('about-admin.index') }}" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </form>
@endsection
