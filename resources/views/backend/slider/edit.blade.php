@extends('backend.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Slider</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Slider</li>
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
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-12">
                                    <a href="{{ route('slider.index') }}" class="btn btn-primary "> + Add Role</a>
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
                        <form action="{{ route('slider.update', $slider->id) }}" method="Post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="enter your name" value="{{$slider['name']}}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="image">Image</label>
                                        <input type="file" name="image" class="form-control">
                                        <img src="{{asset('images/slider/' .$slider['image'])}}" height="100" alt="">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="des">Description</label>
                                        <textarea name="desc" class="form-control" placeholder="enter your description">{{$slider['desc']}}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" @if($slider['status'] == 'active') selected @endif>Active</option>
                                            <option value="in-active" @if($slider['status'] == 'in-active') selected @endif>in-active</option>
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
