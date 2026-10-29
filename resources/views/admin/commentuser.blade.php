@extends('./admin/dashboard')
@section('title','Comments')
@section('content')
  <!-- Page Content  -->
  <div id="content-page" class="content-page">
    <div class="container-fluid">
       <div class="row">
          <div class="col-sm-12">
                <div class="iq-card">
                   <div class="iq-card-header d-flex justify-content-between">
                      <div class="iq-header-title">
                         <h4 class="card-title">User Comments</h4>
                      </div>
                   </div>
                   <div class="iq-card-body">
                      <div class="table-responsive">
                     
                         <form class="d-flex" action="">
                            <input placeholder="search music/video" type="search" name="search" class="form-control" value="{{$search}}">
                            <button type="submit" class="btn btn-danger">Search</button>
                        </form>
                         <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                           <thead>
                               <tr>
                                <th>Music/Videos names</th>
                                <th>User name</th>
                                <th>rating</th>
                                <th>comment</th>
                                <th>action</th>
                               </tr>
                           </thead>
                           @foreach ($abc as $pa)
                           <tbody>
                               <tr>
                                <td>{{$pa->musicname}}</td>
                                <td>{{$pa->name}}</td>
                                 <td>{{$pa->rating}}/10</td>
                                 <td>{{$pa->comment}}</td>
                                 <td class="text-center">
                                    <a href="/comment/{{$pa->id}}/deletea" class="btn btn-danger">delete</a>
                                   </td>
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