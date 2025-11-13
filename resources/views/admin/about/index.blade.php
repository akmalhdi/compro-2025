@extends('admin.app')
@section('title', 'About Menu')
@section('content')
<div class="table-responsive">
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Title</th>
                <th>Features</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ( $abouts as $k => $a)
            <tr>
                <td>{{$k+1}}</td>
                <td><img width="70" src="{{asset('storage/' . $a->image)}}" alt=""></td>
                <td>{{$a->title}}</td>
                <td>
                    <ul>
                        @foreach ($a->features as $b)
                            <li>{{$b}}</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <a href="{{route('about-admin.edit', $a->id)}}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{route('about-admin.destroy', $a->id)}}" method="post" onsubmit="return confirm('are u sure to delete this?')" class="d-inline">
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
        <a href="{{route('about-admin.create')}}" class="btn btn-info btn-sm">Add</a>
    </div>
</div>
@endsection
