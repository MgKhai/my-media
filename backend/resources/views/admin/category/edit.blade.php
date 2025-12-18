@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div>
                <a href="{{ route('admin#categoryPage') }}" class="btn btn-primary mt-3">Back</a>
            </div>
            <div class="row mt-4">
                <div class="col">
                    <div class="row mt-3">
                        <div class=" col-6 offset-3">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('admin#categoryEdit') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="category_id" value="{{ $editCategory->category_id }}">
                                        <div class="div">
                                            Title: <input type="text" name="title" value="{{ old('title',$editCategory->name) }}" class="form-control @error('title')
                                                is-invalid
                                            @enderror " id="" placeholder="Enter Title...">
                                            @error('title')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror

                                            Description <textarea name="description" value="" class="form-control @error('description')
                                                is-invalid
                                            @enderror" cols="30" rows="5" id="" placeholder="Enter Description...">{{ old('description',$editCategory->description) }}</textarea>
                                            @error('description')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror

                                            <input type="submit" value="Update" class="btn btn-primary mt-2">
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
@endsection