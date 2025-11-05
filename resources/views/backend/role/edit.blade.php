@extends('backend.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Edit Role</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Role</li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <a href="{{ route('roles.index') }}" class="btn btn-primary">← Back to Role List</a>
                        </div>

                        <form action="{{ route('roles.update', $role->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="form-group col-md-6">
                                    <label for="inputName4">Role Name</label>
                                    <input type="text" class="form-control" name="name" id="inputName4"
                                           placeholder="Enter role name"
                                           value="{{ old('name', $role->name) }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <h4>Permissions</h4>
                                <hr>
                                <div class="row">
                                    @foreach ($permission as $permissions)
                                        <div class="custom-control custom-switch col-md-6 mb-2">
                                            <input type="checkbox" id="permission_{{ $permissions->id }}"
                                                   name="permission[]" class="custom-control-input"
                                                   value="{{ $permissions->id }}"
                                                   {{ in_array($permissions->id, $rolePermissions) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="permission_{{ $permissions->id }}">
                                                {{ $permissions->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @error('permission')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
