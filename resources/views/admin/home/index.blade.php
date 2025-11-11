@extends('admin.app')
@section('title', 'Home Menu')
@section('content')
<div class="table-responsive">
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Subtitle</th>
                <th>Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ( $homes as $k => $h)
            <tr>
                <td></td>
                <td><img src="{{asset('storage/' . $h->image)}}" alt=""></td>
                <td>{{$h->subtitle}}</td>
                <td>{{$h->title}}</td>
                <td></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-5">
        <a href="{{route('home-admin.create')}}" class="btn btn-info btn-sm">Add</a>
    </div>
</div>
@endsection
