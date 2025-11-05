@extends('backend.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">About</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">About</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-12">
                        <a href="{{ route('about.create') }}" class="btn btn-primary "> + Add About</a>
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
                            <th>Image</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Website</th>
                            <th>Age</th>
                            <th>Education</th>
                            <th>Address</th>
                            <th>Freelance</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($about as $abouts)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $abouts['name'] }}</td>
                                <td>
                                    <img src="{{ asset('images/about/' . $abouts['image']) }}" height="100" alt="">
                                </td>
                                <td>{{ $abouts['email'] }}</td>
                                <td>{{ $abouts['phone'] }}</td>
                                <td>{{ $abouts['website'] }}</td>
                                <td>{{ $abouts['age'] }}</td>
                                <td>{{ $abouts['education'] }}</td>
                                <td>{{ $abouts['address']}}</td>
                                <td>{{ $abouts['freelance']}}</td>
                                <td>{{ $abouts['desc']}}</td>
                                <td>{{ $abouts['status'] }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="{{ route('about.edit', $abouts->id) }}"><i
                                            class="fa-solid fa-pen-to-square"></i> Edit</a>
                                    <form method="POST" action="{{ route('about.destroy', $abouts->id) }}"
                                        style="display:inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return  confirm('Are you sure delete ???')">
                                            Delete</button>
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
