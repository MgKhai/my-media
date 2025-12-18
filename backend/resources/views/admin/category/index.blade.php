@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mt-4">
                <div class="col">
                    <div class="row">
                        <div class="col-4 ">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('admin#categoryCreate') }}" method="POST">
                                        @csrf

                                        <div class="div">
                                            Title: <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title')
                                                is-invalid
                                            @enderror " id="" placeholder="Enter Title...">
                                            @error('title')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror

                                            Description <textarea name="description" value="" class="form-control @error('description')
                                                is-invalid
                                            @enderror" cols="30" rows="5" id="" placeholder="Enter Description...">{{ old('description') }}</textarea>
                                            @error('description')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror

                                            <input type="submit" value="Create" class="btn btn-primary mt-2">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-6 mt-2">
                            <div class="card">
                              <div class="card-header">
                                <h3 class="card-title">Category Table</h3>

                                <div class="card-tools">
                                  <form action="{{ route('admin#categoryPage') }}" method="GET">

                                    <div class="input-group input-group-sm" style="width: 150px;">
                                        <input type="text" name="searchKey" class="form-control float-right" value="{{ request('searchKey') }}" placeholder="Search by Title">

                                        <div class="input-group-append">
                                          <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                          </button>
                                        </div>
                                      </div>
                                  </form>
                                </div>
                              </div>
                              <!-- /.card-header -->
                              <div class="card-body table-responsive p-0">
                                <table class="table table-hover text-nowrap text-center">
                                  <thead>
                                    <tr>
                                      <th>ID</th>
                                      <th>Title</th>
                                      <th>Description</th>
                                      <th></th>
                                    </tr>
                                  </thead>
                                  <tbody>

                                    @foreach ($categoriesData as $category)
                                    <tr>
                                        <td>{{ $category->category_id }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td>
                                            <a href="{{ route('admin#categoryEditPage',$category->category_id) }}" class="btn btn-sm bg-dark text-white"><i class="fas fa-edit"></i></a>
                                            {{-- <a href="{{ route('admin#categoryDelete',$category->category_id) }}" class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a> --}}
                                            <button type="button" class="btn btn-sm bg-danger text-white" onclick="deleteProcess({{$category->category_id}})"><i class="fas fa-trash-alt"></i></button>
                                        </td>
                                      </tr>
                                    @endforeach


                                    </tbody>
                                </table>
                              </div>
                              <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                          </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection

@section('js-content')
<script>
    function deleteProcess($id){
        Swal.fire({
          title: "Are you sure?",
          text: "You won't be able to revert this!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, delete it!"
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: "Deleted!",
              text: "Your file has been deleted.",
              icon: "success"
            });
            setInterval(() => {
                window.location.href = '/category/delete/'+$id;
            }, 1000);
          }
        });
    }
</script>
@endsection