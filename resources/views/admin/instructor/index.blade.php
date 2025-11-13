@extends('admin.app')
@section('title', 'Instructor Menu')
@section('content')
<div class="table-responsive">
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Name</th>
                <th>Major</th>
                <th>Social Media</th>
                <th>Social Media URL</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ( $instructor as $k => $i)
            <tr>
                <td>{{$k+1}}</td>
                <td><img width="70" src="{{asset('storage/' . $i->image)}}" alt=""></td>
                <td>{{$i->name}}</td>
                <td>{{$i->major}}</td>
                <td>
                    <ul>
                        @php
                            $sosmedIcon = $i->sosmed ?? ['null'];
                        @endphp
                        @foreach ($sosmedIcon as $b)
                            <li>{{$b}}</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <ul>
                        @php
                            $sosmedUrl = $i->sosmed_urls ?? ['null'];
                        @endphp
                        @foreach ($sosmedUrl as $c)
                            <li>{{$c}}</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <a href="{{route('instructor.edit', $i->id)}}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{route('instructor.destroy', $i->id)}}" method="post" onsubmit="return confirm('are u sure to delete this?')" class="d-inline">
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
        <a href="{{route('instructor.create')}}" class="btn btn-info btn-sm">Add</a>
    </div>
</div>
@endsection
