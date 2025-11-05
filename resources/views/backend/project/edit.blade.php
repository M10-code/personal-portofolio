@extends('backend.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Project</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Project</li>
                            <li class="breadcrumb-item active">create</li>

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
                                    <a href="{{ route('project.index') }}" class="btn btn-primary "> + list Project</a>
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
                        <form action="{{ route('project.update', $project->id) }}" method="Post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label for="name">Title</label>
                                        <input type="text" name="title" class="form-control"
                                            placeholder="enter your name" value="{{$project['title']}}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="enter your name" value="{{$project['name']}}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="image">Image</label>
                                        <input type="file" name="image" class="form-control">
                                        <img src="{{asset('images/project/' .$project['image'])}}" height="100" alt="">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" @if($project['status'] == 'active') selected @endif>Active</option>
                                            <option value="in-active" @if($project['status'] == 'in-active') selected @endif>in-active</option>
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
