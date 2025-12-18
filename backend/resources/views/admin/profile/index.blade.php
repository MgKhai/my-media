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
                                <legend class="text-center">User Profile</legend>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="activity">
                                        <form class="form-horizontal" action="{{ route('profile#update') }}" method="post">
                                            @csrf
                                            <div class="form-group row">
                                                <label for="name"
                                                    class="col-sm-2 col-form-label">Name</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                                        value="{{ old('name',$userData->name) }}" placeholder="Name">
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="email"
                                                    class="col-sm-2 col-form-label">Email</label>
                                                <div class="col-sm-10">
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                                        value="{{ old('email',$userData->email) }}" placeholder="Email">
                                                        @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="phone"
                                                    class="col-sm-2 col-form-label">Phone</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone"
                                                        value="{{ old('phone',$userData->phone) }}" placeholder="Phone...">
                                                        @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="address"
                                                    class="col-sm-2 col-form-label">Addr</label>
                                                <div class="col-sm-10">
                                                    <textarea class="form-control @error('address') is-invalid @enderror" name="address" value="" rows="5" cols="30"
                                                        placeholder="Address..">{{ old('address',$userData->address) }}</textarea>
                                                        @error('address')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="phone"
                                                    class="col-sm-2 col-form-label">Gender</label>
                                                <div class="col-sm-10">
                                                    <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                                                        <option value="">
                                                            Choose option
                                                        </option>
                                                        <option value="male" @if(old('gender',$userData->gender) == 'male') selected @endif>
                                                            Male
                                                        </option>
                                                        <option value="female" @if(old('gender',$userData->gender) == 'female') selected @endif>
                                                            Female
                                                        </option>

                                                    </select>
                                                    @error('gender')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror

                                                </div>
                                            </div>


                                            <div class="form-group row">
                                                <div class="offset-sm-2 col-sm-10">
                                                    <button class="btn bg-dark text-white" type="submit">Edit Profile</button>
                                                </div>
                                            </div>
                                        </form>
                                        <div class="form-group row">
                                            <div class="offset-sm-2 col-sm-10">
                                                <a href="{{ route('profile#changePasswordPage') }}">Change Password</a>
                                            </div>
                                        </div>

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