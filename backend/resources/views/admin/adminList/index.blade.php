@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Admin List Table</h3>

                        <div class="card-tools">
                         <form action="{{ route('admin#listpage') }}" method="get">
                            <div class="input-group input-group-sm" style="width: 150px;">
                                <input type="text" name="searchKey" value="{{ request('searchKey') }}" class="form-control float-right" placeholder="Search">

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
                              <th>User ID</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Phone</th>
                              <th>Address</th>
                              <th>Gender</th>
                              <th></th>
                            </tr>
                          </thead>
                          <tbody>

                            @foreach ($userData as $user)
                            <tr>
                              <td>{{$user->id}}</td>
                              <td>{{$user->name}}</td>
                              <td>{{$user->email}}</td>
                              <td>{{$user->phone != '' ? $user->phone:'-'}}</td>
                              <td>{{$user->address != '' ? $user->address:'-'}}</td>
                              <td>{{$user->gender != '' ? $user->gender:'-'}}</td>
                              <td>

                                <button type="button" class="btn btn-sm bg-danger text-white @if (Auth::user()->id == $user->id)
                                    disabled
                                @endif" onclick="deleteProcess({{$user->id}})"><i class="fas fa-trash-alt"></i></button>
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
                window.location.href = '/admin/list/delete/'+$id;
            }, 1000);
          }
        });
    }
</script>
@endsection