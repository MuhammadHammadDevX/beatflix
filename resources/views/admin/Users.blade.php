@extends('./admin/dashboard')
@section('title','Users')
@section('content')

  <!-- Page Content  -->
  <div id="content-page" class="content-page">
    <div class="container-fluid">
       <div class="row">
          <div class="col-sm-12">
                <div class="iq-card">
                   <div class="iq-card-header d-flex justify-content-between">
                      <div class="iq-header-title">
                         <h4 class="card-title">Users List</h4>
                      </div>
                   </div>
                   <div class="iq-card-body">
                      <div class="table-responsive">
                     
                         <form class="d-flex" action="">
                            <input type="search" name="search" class="form-control" value="{{$search}}">
                            <button type="submit" class="btn btn-danger">Search</button>
                        </form>
                         <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                           <thead>
                               <tr>
                                  <th>id</th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Role</th>
                                  <th>Created at</th>
                               </tr>
                           </thead>
                           @foreach ($abc as $p)
                           <tbody>
                               <tr>
                                <td>{{$p->id}}</td>
                                <td>{{$p->name}}</td>
                                <td>{{$p->email}}</td>
                                <td>{{$p->is_admin}}</td>
                                <td>{{$p->created_at}}</td>
                               </tr>
                           </tbody>
                           @endforeach
                         </table>
                      </div>
                   </div>
                </div>
          </div>
       </div>
    </div>
 </div>
 </div>
 <!-- Wrapper END -->

@endsection