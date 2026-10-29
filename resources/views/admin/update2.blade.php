@extends('./admin/dashboard')
@section('title','Update Videos')
@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="rounded h-100 p-4">
                <h2 class="mb-4  text-center">update PRODUCT</h2>
                <form action="{{url('/products/' . $abc->id . '/update')}}" method="post" enctype="multipart/form-data">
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
                        <label for="exampleInputEmail1" class="form-label">Update Music</label>
                        <input type="file" name="image" value="{{$abc->image}}" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                            <video controls src="{{asset('prod/' . $abc->Music)}}" ></video>

              
                    </div>
                   
                    <button type="submit" class="btn btn-primary">Update Video Music</button>
                </form>
            </div>
        </div>
    </div>
@endsection