@extends('admin.app')
@section('title', 'Course Menu')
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
            @foreach ( $category as $k => $c)
            <tr>
                <td>{{$k+1}}</td>
                <td><img width="70" src="{{asset('storage/' . $c->image)}}" alt=""></td>
                <td>{{$c->subtitle}}</td>
                <td>{{$c->title}}</td>
                <td>
                    <a href="{{route('category.edit', $c->id)}}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{route('category.destroy', $c->id)}}" method="post" onsubmit="return confirm('are u sure to delete this?')" class="d-inline">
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
        <a href="{{route('category.create')}}" class="btn btn-info btn-sm">Add</a>
    </div>
</div>
@endsection
