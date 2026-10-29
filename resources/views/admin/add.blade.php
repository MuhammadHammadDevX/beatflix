@extends('./admin/dashboard')
@section('title','Add Musics')
@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class=" rounded h-100 p-4">
                <h2 class="mt-2  text-center">ADD Music</h2>
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        @if (session('success'))
                            alert('{{ session('success') }}');
                        @endif
                    });
                </script>
                <form action="/adddata" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                  
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Genre</label>
                        <input type="text" name="genre" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                       <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Album</label>
                        <input type="text" name="album" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                       <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Artist</label>
                        <input type="text" name="artist" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Year</label>
                        <input type="text" name="year" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
              
                    </div>
                       <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Language</label>
                        <input type="text" name="language" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
            
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Select Audio</label>
                        <input type="file" name="image" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
              
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Select image</label>
                        <input type="file" name="imagee" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
              
                    </div>
                   
                    <button type="submit" class="btn btn-primary">Add Audio Music</button>
                </form>
            </div>
        </div>
    </div>
@endsection