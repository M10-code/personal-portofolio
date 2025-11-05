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
                            <li class="breadcrumb-item active">edit</li>

                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header ">
                            <div class="row">
                                <div class="col-md-12">
                                    <a href="{{ route('about.index') }}" class="btn btn-primary "> + list about</a>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        @if (session()->has('success'))
                                            <div class="alert alert-success">
                                                {{ session()->get('success') }}
                                            </div>
                                        @endif
                                        @if (session()->has('error'))
                                            <div class="alert alert-danger">
                                                {{ session()->get('error') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                        <form action="{{ route('about.update', $about->id) }}" method="Post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="enter your name" value="{{ $about['name'] }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="image">Image</label>
                                        <input type="file" name="image" class="form-control">
                                        <img src="{{ asset('images/about/' . $about['image']) }}" height="100" alt="">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="name">Email</label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="enter your email" value="{{ $about['email'] }}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone" class="form-control"
                                            placeholder="enter your phone" value="{{ $about['phone'] }}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="website">Website</label>
                                        <input type="text" name="website" class="form-control"
                                            placeholder="enter your phone" value="{{ $about['website'] }}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="age">Age</label>
                                        <input type="number" name="age" class="form-control"
                                            value="{{ $about['age'] }}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="freelance" class="form-label">Freelance</label>
                                        <select name="freelance" id="freelance" class="form-control">
                                            
                                            <option value="available" @if ($about['freelance'] == 'available') selected @endif>
                                                Available</option>
                                            <option value="not available" @if ($about['freelance'] == 'not available') selected @endif>
                                                Not Available</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="age">Education</label>
                                        <input type="text" name="education" class="form-control"
                                            value="{{ $about['education'] }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description">Description</label>
                                        <textarea name="description" class="form-control">{{ $about['desc'] }}</textarea>
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="phone">Address</label>
                                        <input type="text" name="address" class="form-control"
                                            value="{{ $about['address'] }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" @if($about['status'] == 'active') selected @endif>Active</option>
                                            <option value="in-active" @if($about['status'] == 'in-active' ) selected @endif>in-active</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 my-3">
                                    <button type="cancel" class="btn btn-danger">cancel</button>
                                    <button type="update" class="btn btn-primary">update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
