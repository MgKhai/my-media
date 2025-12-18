@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mt-4">
                <div class="col-8 offset-3 mt-5">
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header p-2">
                                <legend class="text-center">Password Change</legend>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="activity">
                                        <form class="form-horizontal" action="{{ route('profile#changePassword') }}" method="post">
                                            @csrf
                                            <div class="form-group row">

                                                <div class="col-sm-10">
                                                    Old Password:<input type="password" class="form-control @error('oldPassword')
                                                        is-invalid
                                                    @enderror " name="oldPassword"
                                                        value="{{ old('oldPassword') }}"placeholder="Old Password...">
                                                        @error('oldPassword')
                                                            <small class="invalid-feedback">{{ $message }}</small>
                                                        @enderror

                                                </div>
                                            </div>
                                            <div class="form-group row">

                                                <div class="col-sm-10">
                                                    NewPassword:<input type="password" class="form-control @error('newPassword')
                                                        is-invalid
                                                    @enderror " name="newPassword"
                                                        value="{{ old('newPassword') }}"placeholder="New Password...">
                                                    @error('newPassword')
                                                        <small class="invalid-feedback">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">

                                                <div class="col-sm-10">
                                                    Confirm Password:<input type="password" class="form-control @error('confirmPassword')
                                                        is-invalid
                                                    @enderror " name="confirmPassword"
                                                        value="{{ old('confirmPassword') }}"placeholder="Confirm Password...">
                                                    @error('confirmPassword')
                                                        <small class="invalid-feedback">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="offset-sm-2 col-sm-10">
                                                    <button type="submit" class="btn bg-dark text-white">Change Password</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection