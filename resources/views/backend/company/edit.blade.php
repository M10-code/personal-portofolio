@extends('backend.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">My Profile</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">my profile</li>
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
                        <form action="{{ route('company.update', $company->id) }}" method="Post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label for="name">Company_Name</label>
                                        <input type="text" name="name" class="form-control" value="{{$company['name']}}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="name">Email</label>
                                        <input type="text" name="email" class="form-control" value="{{$company['email']}}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="name">Phone</label>
                                        <input type="number" name="phone" class="form-control" value="{{$company['phone']}}">
                                    </div>
                                    <div class="col-md-6 ">
                                        <label for="name">Address</label>
                                        <input type="text" name="address" class="form-control" value="{{$company['address']}}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="logo">Logo</label>
                                        <input type="file" name="logo" class="form-control">
                                        <img src="{{asset('images/company/logo/' .$company['logo'])}}" height="100" alt="">
                                    </div>
                                     <div class="col-md-6">
                                        <label for="favicon">Favicon</label>
                                        <input type="file" name="favicon" class="form-control">
                                        <img src="{{asset('images/company/favicon/' .$company['favicon'])}}" height="100" alt="">
                                    </div>
                                      <div class="col-md-6 ">
                                        <label for="name">Facebook</label>
                                        <input type="text" name="facebook" class="form-control" value="{{ $company['facebook']}}">
                                    </div>
                                      <div class="col-md-6 ">
                                        <label for="name">Twitter</label>
                                        <input type="text" name="twitter" class="form-control" value="{{ $company['twitter']}}">
                                    </div>
                                      <div class="col-md-6 ">
                                        <label for="name">Youtube</label>
                                        <input type="text" name="youtube" class="form-control" value="{{ $company['youtube']}}">
                                    </div>
                                      <div class="col-md-6 ">
                                        <label for="name">Instgram</label>
                                        <input type="text" name="instagram" class="form-control" value="{{{ $company['instagram']}}}">
                                    </div>
                                      <div class="col-md-6 ">
                                        <label for="name">Tiktok</label>
                                        <input type="text" name="tiktok" class="form-control" value="{{$company['tiktok']}}">
                                    </div>
                                      <div class="col-md-6 ">
                                        <label for="name">Whatsapp</label>
                                        <input type="text" name="whatsapp" class="form-control" value="{{ $company['whatsapp']}}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="select">select</option>
                                            <option value="active" @if($company['status'] == 'active') selected @endif>Active</option>
                                            <option value="in-active" @if($company['status'] == 'in-active') selected @endif>in-active</option>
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
