@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Trend Post List</h3>

                        <div class="card-tools">
                         <form action="" method="get">
                            <div class="input-group input-group-sm" style="width: 150px;">
                                <input type="text" name="searchKey" value="" class="form-control float-right" placeholder="Search">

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
                              <th>Post ID</th>
                              <th>Title</th>
                              <th>Image</th>
                              <th>View Count</th>
                              <th></th>
                            </tr>
                          </thead>
                          <tbody>

                            @foreach ($trendPostData as $post)
                            <tr>
                              <td>{{$post->post_id}}</td>
                              <td>{{$post->title}}</td>
                              <td>
                                <img src="{{ asset('postImages/'.$post->image) }}" style="height: 100px; width: 100px; object-fit:cover;">
                              </td>
                              <td><i class="fa-solid fa-eye"></i>{{$post->view_count}}</td>
                              <td>

                                {{-- <button type="button" class="btn btn-sm bg-danger text-white @if (Auth::user()->id == $user->id)
                                    disabled
                                @endif" onclick="deleteProcess({{$user->id}})"><i class="fas fa-trash-alt"></i></button> --}}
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
@endsection