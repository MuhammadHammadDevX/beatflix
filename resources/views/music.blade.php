<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>Musics</title>

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/favicon.ico">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{asset('style.css')}}">
    <script src="https://code.jquery.com/jquery-3.4.0.js"></script>
    <script src="{{asset('oyoplayer.js')}}"></script>
    <link rel="stylesheet" href="{{asset('oyoplayer.css')}}">

 <style>
    @media only screen and (max-width:768px){
        .pp{
text-align: center;
padding-left:0px;

}  
    }
    .pp{
font-size: 18px;
padding-left:20px
    }

     
    .navbar {
      background-color: transparent;
      transition: background-color 0.5s ease;
    }
    .navbar.scrolled {
      background-color: black;
    }
    .navbar.toggled {
      background-color: black;
    }
    .navbar-nav .nav-item {
    padding-right: 20px;    
    }
    @media (max-width: 991.98px) {
      .navbar-nav {
        text-align: center;
      }
      .navbar-nav .nav-item {
        width: 100%;
        padding-right: 0px;    

      }
      .dropdown-item{
        display:flex;justify-content:center

      }


    }
    .dropdown-item{
color: black;
background-color: white;
border: 2px solid black;
border-radius: 10px;
width: 90px;
font-size: 16px;
}
.dropdown-item:hover{
background-color: black;
color: white;
border: 2px solid white;
border-radius: 10px;
width: 90px;
font-size: 16px;
font-weight:400;
}

 </style>
</head>
<body>
                                                                                    


    <!-- ##### Header Area Start ##### -->
    <nav class="navbar py-3  navbar-expand-lg fixed-top navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="/home"><img style="width: 170px;" src="img/BEATFLIX2.png" alt=""></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/music">Musics</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/video">Video</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/events">Events</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="/contactus">Contact</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        
              
             <li class="nav-item dropdown">
              <a style="color: white;" id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                {{ Auth::user()->name }}
              </a>
              <div style="background:transparent;border:none" class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <a style="" class="dropdown-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
                  {{ __('Logout') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                  @csrf
                </form>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- ##### Header Area End ##### -->


      <!-- ##### Breadcumb Area Start ##### -->
      <section class="breadcumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/breadcumb3.jpg);">
        <div class="bradcumbContent">
            <p>See what’s new</p>
            <h2>Latest Musics</h2>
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
                        
                    <div class="single-song-area d-flex flex-wrap align-items-end mt-5">
                        
                        <div class="song-thumbnail">
                            {{-- <img style="width: 200px;height:200px" src="{{asset('prod/' . $abc->image)}}" ></img> --}}
                            <img  src="{{asset('prod/' . $p->image)}}" alt="">
                        </div>
                        
                        <div style="background-color: #000000;padding-top:24px" class="song-play-area">
                            <div class="song-name">
                                <p class="pp">{{$p->name}}</p>
                            </div>
                           
                              <audio class="audio green-audio-player" style="width: 100%;background-color:#000000" controls src="{{asset('prod/' . $p->Music)}}" ></audio>

                        </div>
                          <table style="border:none" class="table mt-2">
                                <thead style="border:none">
                                    <tr style="border:none">
                                        <th style="border:none" class="text-center p-1" scope="col">Genre</th>
                                        <th style="border:none" class="text-center p-1" scope="col">Album</th>
                                        <th style="border:none" class="text-center p-1" scope="col">Artist</th>
                                        <th style="border:none" class="text-center p-1" scope="col">Year</th>
                                        <th style="border:none" class="text-center p-1" scope="col">Language</th>
                                    </tr>
                                </thead>
                                <tbody>                                    
                                    <tr>
                                     
                                        <td class="text-center p-1">{{$p->Genre}}</td>
                                        <td class="text-center p-1">{{$p->Album}}</td>
                                        <td class="text-center p-1">{{$p->Artist}}</td>
                                        <td class="text-center p-1">{{$p->Year}}</td>
                                        <td class="text-center p-1">{{$p->language}}</td>
                                    </tr>   
                                </tbody>
                            </table>
                    </div>
                    
              <form id="myForm" style="width:100%" class="d-flex justify-content-between" action="/adddata3" method="post" enctype="multipart/form-data">
                    @csrf  

                    <div class="mb-3">
                    <input style="width:100px;display: none" value="{{$p->name}}" type="text" name="musicname" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp"> 
                    </div>
                    <div class="mb-3">
                        <input  required style="width:100px;height: 50px "  placeholder="Rate/10" type="number" min="1" max="10" name="rating" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
              
                    </div>
                       <div class="mb-3">
                            <textarea style="height: 50px " minlength="20" required placeholder="enter a comment..." type="text" name="comment" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp"cols="100" rows="2"></textarea>
            
                    </div>  
                    <div style="display: none" class="mb-3">
                      <textarea  placeholder="enter a comment for admin..." type="text" name="name" class="form-control" id="exampleInputEmail1"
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
   

      <!-- ##### Footer Area Start ##### -->
      <footer class="footer-area">
        <div class="container">
            <div class="row d-flex flex-wrap align-items-center">
                <div class="col-12 col-md-6">
                    <a href="#"><img style="width: 170px;" src="img/BEATFLIX2.png" alt=""></a>
                    <p class="copywrite-text"><a href="#"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved |<i class="fa fa-heart-o" aria-hidden="true"></i><a href="/home">Beatflix</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                </div>

                <div class="col-12 col-md-6">
                    <div class="footer-nav">
                        <ul>
                            <li><a href="/home">Home</a></li>
                            <li><a href="/music">Musics</a></li>
                            <li><a href="/video">Videos</a></li>
                            <li><a href="/events">Events</a></li>
                            <li><a href="/contactus">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
   
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

    <!-- Popper js -->
    <script src="{{asset('js/bootstrap/popper.min.js')}}"></script> 
    <!-- Bootstrap js -->
    <script src="{{asset('js/bootstrap/bootstrap.min.js')}}"></script>
    <!-- All Plugins js -->
    <script src="{{asset('js/plugins/plugins.js')}}"></script>
    <!-- Active js -->
    <script src="{{asset('js/active.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
       $(document).ready(function () {
      $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
          $('.navbar').addClass('scrolled');
        } else {
          $('.navbar').removeClass('scrolled');
        }
      });

      $('.navbar-toggler').click(function() {
        $('.navbar').toggleClass('toggled');
      });
    });
  </script>
 
</body>

</html>




   
   
   
