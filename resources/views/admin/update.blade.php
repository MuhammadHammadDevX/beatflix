@extends('./admin/dashboard')
@section('title','Update Musics')
@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="rounded h-100 p-4">
                <h2 class="mb-4  text-center">update PRODUCT 1</h2>
                <form action="{{url('/productss/' . $abc->id . '/updatee')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Name</label>
                        <input type="text" name="name" value="{{$abc->name}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                  
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Genre</label>
                        <input type="text" name="genre" value="{{$abc->Genre}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                       <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Album</label>
                        <input type="text" name="album" value="{{$abc->Album}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                       <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Artist</label>
                        <input type="text" name="artist" value="{{$abc->Artist}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Year</label>
                        <input type="text" name="year" value="{{$abc->Year}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
              
                    </div>
                       <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Language</label>
                        <input type="text" name="language" value="{{$abc->language}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Select music</label>
                        <input type="file" name="image" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                            {{-- <audio controls src="{{asset('prod/' . $p->Music)}}" ></audio> --}}

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Select image</label>
                        <input type="file" name="imagee" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                            <img style="width: 200px;height:200px" src="{{asset('prod/' . $abc->image)}}" ></img>
              
                    </div>
                   
                    <button type="submit" class="btn btn-primary">update Audio Music</button>
                </form>
            </div>
        </div>
    </div>
@endsection