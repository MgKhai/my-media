@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div>
                <a href="{{ route('admin#postPage') }}" class="btn btn-primary mt-3">Back</a>
            </div>
            <div class="row mt-4">
                <div class="col">
                    <div class="row mt-3">
                        <div class=" col-6 offset-3">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('admin#postEdit') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" value="{{ $post->post_id }}" name="postId">
                                        <div class="text-center">
                                            <img id='preview' src="{{ asset('postImages/'.$post->image) }}" alt="" style="width: 200px; height: 200px; object-fit:cover;">
                                        </div>
                                        <div class="div">
                                            Title: <input type="text" name="title" value="{{ old('title',$post->title) }}" class="form-control @error('title')
                                                is-invalid
                                            @enderror " id="" placeholder="Enter Title...">
                                            @error('title')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror

                                            <img id='preview' src="" alt="">
                                            <input type="file" name="image" value="old('image')" class="form-control @error('image')
                                                is-invalid
                                            @enderror" accept="image/*" onchange="previewImage(event)">
                                            @error('image')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror



                                            <select name="categoryId" id="" class="form-control mt-2 @error('categoryId')
                                                is-invalid
                                            @enderror">
                                                <option value="">Choose Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->category_id }}" @if (old('categoryId',$post->category_id) == $category->category_id)
                                                        selected
                                                    @endif>{{ $category->name }}</option>
                                                @endforeach



                                            </select>
                                            @error('categoryId')
                                                <small class="invalid-feedback">{{$message}}</small>
                                            @enderror

                                            Description <textarea name="description" value="" class="form-control @error('description')
                                                is-invalid
                                            @enderror" cols="30" rows="5" id="" placeholder="Enter Description...">{{ old('description', $post->post_description) }}</textarea>
                                            @error('description')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror

                                            <input type="submit" value="Update Post" class="btn btn-primary mt-2">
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

@section('js-content')
<script>
    function previewImage(event) {
        let reader = new FileReader();
        reader.onload = function(){
            let output = document.getElementById('preview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
    </script>
@endsection