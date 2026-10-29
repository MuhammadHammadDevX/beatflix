@extends('master')
@section('title','Videos')
@section("banner2")

          <!-- ##### Breadcumb Area Start ##### -->
      <section class="breadcumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/breadcumb3.jpg);">
        <div class="bradcumbContent">
            <p>See what’s new</p>
            <h2>Latest Albums</h2>
        </div>
    </section>
    <!-- ##### Breadcumb Area End ##### -->


    <!-- ##### Song Area Start ##### -->
    <div class="one-music-songs-area mb-70 mt-50">
        <div class="container">
            <div class="row">

               <script>
                document.addEventListener("DOMContentLoaded", function() {
                    @if (session('success'))
                        alert('{{ session('success') }}');
                    @endif
                });
            </script>
                <!-- Single Song Area -->
                <div class="col-12">
                    <form class="d-flex justify-content-end" action="">
                        <input style="height:49px;width:420px" type="search" name="search" class="form-control"  id="exampleInputEmail1" aria-describedby="emailHelp"  placeholder="search here" value="{{$search}}">
                        <button style="padding: 0%;min-width:120px !important;" type="submit" class="btny oneMusic-btn">Search</button>
                    </form>
                    @foreach ($data as $p)
                        
                    <div class="single-song-area mb-30 d-flex flex-wrap align-items-end">
                        
               
                        
                        <div class="container-fluid">
                          <div class="row">
                            <div class="col-md-6">
                                <div>
                                    <video style="width:100%" controls>
                                        <source src="{{asset('prod/' . $p->Music)}}" type="video/mp4">
                                        </video>
                                        <div class="song-name">
                                            <h5 style="" class="">{{$p->name}}</h5>
                                        </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                <div class="col-md-6 col-6 ">
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a" scope="col">Genre</div>
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a" scope="col">Album</div>
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a" scope="col">Artist</div>
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a" scope="col">Year</div>
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a" scope="col">Language</div>
                                </div>
                                <div class="col-md-6 col-6">
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a2">{{$p->Genre}}</div>
                                    <div  style="padding:10px;padding-top:16px"class="text-center head-a2">{{$p->Album}}</div>
                                    <div style="padding:10px;padding-top:16px" class="text-center head-a2">{{$p->Artist}}</div>
                                    <div  style="padding:10px;padding-top:16px"class="text-center head-a2">{{$p->Year}}</div>
                                    <div  style="padding:10px;padding-top:16px"class="text-center head-a2">{{$p->language}}</div>
                                </div>
                            </div>
                            </div>
                        </div>
                          </div>
                          
                          
                           
                       
                           
                    </div>
                    
                    {{-- @endforeach --}}
                    <form id="myForm" style="width:100%" class="d-flex justify-content-between" action="/adddata3" method="post" enctype="multipart/form-data">
                        @csrf  
    
                        <div class="mb-3">
                        <input style="width:100px;display: none" value="{{$p->name}}" type="text" name="musicname" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp"> 
                        </div>
                        <div class="mb-3">
                            <input style="width:100px;height: 50px " placeholder="Rate/10" type="number" min="1" max="10" name="rating" class="form-control" required id="exampleInputEmail1"
                                aria-describedby="emailHelp">
                  
                        </div>
                           <div class="mb-3">
                                <textarea  style="height: 50px" minlength="20" id="limitedTextarea" placeholder="enter a comment..." type="text" name="comment" class="form-control"
                                aria-describedby="emailHelp"cols="100" rows="2" required></textarea>
                
                        </div>  
                        <div style="display: none" class="mb-3">
                            <textarea  placeholder="enter a comment for admin..." type="text" name="name" class="form-control"
                            aria-describedby="emailHelp"cols="100" rows="1">
                            {{ Auth::user()->name }}
                        </textarea>

            
                    </div>  
                        <div>
                            <button style="padding: 0%;min-width:120px !important;" type="submit" class="btny oneMusic-btn">Add comment</button>
                        </div>                 
                    </form>
                
                        @endforeach     
                </div>

  

            </div>
        </div>
    </div>
    <!-- ##### Song Area End ##### -->
   
@endsection
