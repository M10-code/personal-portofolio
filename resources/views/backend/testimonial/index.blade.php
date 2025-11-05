@extends('backend.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Testimonial</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Testimonial</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-12">
                        <a href="{{ route('testimonial.create') }}" class="btn btn-primary "> + Add Testimonial</a>
                    </div>
                </div>
                <div class="row px-2 pt-2">
                    <div class="col-md-12">
                        @if (session()->has('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session()->has('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="data">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Image</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($test as $tests)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $tests['name'] }}</td>
                                <td>{{$tests['company']}}</td>
                                <td>
                                    <img src="{{ asset('images/testimonial/' . $tests->image) }}" height="100">
                                </td>
                                <td>{{ $tests['description'] }}</td>
                                <td>{{ $tests['status'] }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="{{ route('testimonial.edit', $tests->id) }}"><i
                                            class="fa-solid fa-pen-to-square"></i> Edit</a>
                                    <form method="POST" action="{{ route('testimonial.destroy', $tests->id) }}"
                                        style="display:inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return  confirm('Are you sure delete ???')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
