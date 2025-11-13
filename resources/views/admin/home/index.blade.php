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
                <td>{{$k+1}}</td>
                <td><img width="70" src="{{asset('storage/' . $h->image)}}" alt=""></td>
                <td>{{$h->subtitle}}</td>
                <td>{{$h->title}}</td>
                <td>
                    <a href="{{route('home-admin.edit', $h->id)}}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{route('home-admin.destroy', $h->id)}}" method="post" onsubmit="return confirm('are u sure to delete this?')" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash3"></i> Delete</button>
                        </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-5">
        <a href="{{route('home-admin.create')}}" class="btn btn-info btn-sm">Add</a>
    </div>
</div>
@endsection
