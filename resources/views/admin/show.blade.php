@extends('./admin/dashboard')
@section('title','Show Musics')
@section('content')

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="rounded h-100 p-4">
                <h2 class="mb-4 text-center">SHOW PRODUCT</h2>
                <form class="d-flex" action="">
                    <input type="search" name="search" class="form-control" value="{{$search}}">
                    <button type="submit" class="btn btn-danger">Search</button>
                </form>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Genre</th>
                            <th scope="col">Album</th>
                            <th scope="col">Artist</th>
                            <th scope="col">Year</th>
                            <th scope="col">Language</th>
                            <th scope="col">Image</th>
                            <th scope="col">Music</th>
                            <th scope="col">M.status</th>
                            <th scope="col">action</th>                       
                            <th scope="col"></th>                       
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $abc as $p )
                            
                        <tr>
                         
                            <td>{{$p->name}}</td>
                            <td>{{$p->Genre}}</td>
                            <td>{{$p->Album}}</td>
                            <td>{{$p->Artist}}</td>
                            <td>{{$p->Year}}</td>
                            <td>{{$p->language}}</td>
                            <td>
                                <img  style="width:80px;height:80px" src="{{asset('prod/' . $p->image)}}" ></img>
                            </td>
                            <td>
                                <audio style="width:200px" controls src="{{asset('prod/' . $p->Music)}}" ></audio>
                            </td>
                            <td>       <a href="/productss/{{$p->id}}" class="btn btn-{{$p->status ? "success" : "danger"}}"> {{$p->status ? "enable" : "disable"}}</a></td>
                                                     <td>
                                                      <a href="/productss/{{$p->id}}/editt" class="btn btn-warning">Update</a>
                                                     </td>
                                                     <td>
                                                        <a href="/productss/{{$p->id}}/deletee" class="btn btn-danger">delete</a>
                                                       </td>
                        </tr>
                      
                    </tbody>
                    @endforeach
                </table>
            </div>
        </div>
@endsection