<!doctype html>
<html lang="en">
<head>
   <!-- Required meta tags -->
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <title>@yield("title")</title>
   <!-- Favicon -->
   <link rel="shortcut icon" href="{{asset('admin/images/favicon.ico')}}" />
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="{{asset('admin/css/bootstrap.min.css')}}">
   <!-- Typography CSS -->
   <link rel="stylesheet" href="{{asset('admin/css/typography.css')}}">
   <!-- Style CSS -->
   <link rel="stylesheet" href="{{asset('admin/css/style.css')}}">
   <!-- Responsive CSS -->
   <link rel="stylesheet" href="{{asset('admin/css/responsive.css')}}">
</head>
<body>
   <!-- loader Start -->
   <!-- <div id="loading">
      <div id="loading-center">
      </div>
   </div> -->
   <!-- loader END -->
   <!-- Wrapper Start -->
   <div class="wrapper">
      <!-- Sidebar  -->
      <div class="iq-sidebar">
         <div class="iq-sidebar-logo d-flex justify-content-between">
            <a href="/home" class="header-logo">
               <img src="{{asset('admin/images/logo.png')}}" class="img-fluid rounded-normal" alt="">
               <div class="logo-title">
                  <span class="text-primary text-uppercase">Beatflix</span> 
               </div>
            </a>
            <div class="iq-menu-bt-sidebar">
               <div class="iq-menu-bt align-self-center">
                  <div class="wrapper-menu">
                     <div class="main-circle"><i class="las la-bars"></i></div>
                  </div>
               </div>
            </div>
         </div>
         <div id="sidebar-scrollbar">
            <nav class="iq-sidebar-menu">
               <ul id="iq-sidebar-toggle" class="iq-menu">
                  <li class="active active-menu">
                     <a href="#dashboard" class="iq-waves-effect" data-toggle="collapse" aria-expanded="true"><span class="ripple rippleEffect"></span><i class="las la-home iq-arrow-left"></i><span>Dashboard</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                     <ul id="dashboard" class="iq-submenu collapse show" data-parent="#iq-sidebar-toggle">
                        <li><a href="/home"><i class="las la-home"></i>Home</a></li>
                        <li><a href="/add"><i class="las la-headphones"></i>Add Music</a></li>
                        <li><a href="/show"><i class="lar la-file-audio"></i>Show Music</a></li>
                        <li><a href="/add2"><i class="las la-headphones"></i>Add Video</a></li>
                        <li><a href="/show2"><i class="lar la-file-audio"></i>Show Video</a></li>
                     </ul>
                 
                     <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="false"><span class="ripple rippleEffect"></span><i class="las la-user-tie iq-arrow-left"></i><span>User</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                     <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" style="">
                        <li><a href="/users"><i class="las la-th-list"></i>Users List</a></li>
                        <li><a href="/audiocomment"><i class="las la-th-list"></i>User comments</a></li>
                     </ul>
                 
               </ul>
            </nav>
         </div>
      </div>
      <!-- TOP Nav Bar -->
      <div style="padding:20px" class="iq-top-navbar2">
         <div class="iq-navbar-custom">
            <nav class="navbar navbar-expand-lg navbar-light p-0">
               <div class="iq-menu-bt d-flex align-items-center">
                  <div class="wrapper-menu">
                     <div class="main-circle"><i class="las la-bars"></i></div>
                  </div>
                  <div class="iq-navbar-logo d-flex justify-content-between">
                     <a href="/home" class="header-logo">
                        <img src="{{asset('admin/images/logo.png')}}" class="img-fluid rounded-normal" alt="">
                        <div class="pt-2 pl-2 logo-title">
                           <span class="text-primary text-uppercase">Beatflix</span>
                        </div>
                     </a>
                  </div>
               </div>
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"  aria-label="Toggle navigation">
                  <i class="ri-menu-3-line"></i>
               </button>
               <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="list-unstyled iq-menu-top d-flex justify-content-between mb-0 p-0">
                     <li class="active"><a href="index.html">Home</a></li>
                     <li><a href="latest.html">Latest</a></li>
                     <li><a href="albums.html">Albums</a></li>
                  </ul>
                  <ul class="navbar-nav ml-auto navbar-list">
                     
                      <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                   welcome/ {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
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
            </nav>
         </div>
      </div>
      <!-- TOP Nav Bar END -->
@section('content')
@show
@section('content2')
@show

   
   <!-- Optional JavaScript -->
   <!-- jQuery first, then Popper.js, then Bootstrap JS -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

   <script src="{{asset('admin/js/jquery.min.js')}}"></script>
   <script src="{{asset('admin/js/popper.min.js')}}"></script>
   <script src="{{asset('admin/js/bootstrap.min.js')}}"></script>
   <!-- Appear JavaScript -->
   <script src="{{asset('admin/js/jquery.appear.js')}}"></script>
   <!-- Countdown JavaScript -->
   <script src="{{asset('admin/js/countdown.min.js')}}"></script>
   <!-- Counterup JavaScript -->
   <script src="{{asset('admin/js/waypoints.min.js')}}"></script>
   <script src="{{asset('admin/js/jquery.counterup.min.js')}}"></script>
   <!-- Wow JavaScript -->
   <script src="{{asset('admin/js/wow.min.js')}}"></script>
   <!-- Apexcharts JavaScript -->
   <script src="{{asset('admin/js/apexcharts.js')}}"></script>
   <!-- Slick JavaScript -->
   <script src="{{asset('admin/js/slick.min.js')}}"></script>
   <!-- Select2 JavaScript -->
   <script src="{{asset('admin/js/select2.min.js')}}"></script>
   <!-- Owl Carousel JavaScript -->
   <script src="{{asset('admin/js/owl.carousel.min.js')}}"></script>
   <!-- Magnific Popup JavaScript -->
   <script src="{{asset('admin/js/jquery.magnific-popup.min.js')}}"></script>
   <!-- Smooth Scrollbar JavaScript -->
   <script src="{{asset('admin/js/smooth-scrollbar.js')}}"></script>
   <!-- lottie JavaScript -->
   <script src="{{asset('admin/js/lottie.js')}}"></script>
   <!-- am core JavaScript -->
   <script src="{{asset('admin/js/core.js')}}"></script>
   <!-- am charts JavaScript -->
   <script src="{{asset('admin/js/charts.js')}}"></script>
   <!-- am animated JavaScript -->
   <script src="{{asset('admin/js/animated.js')}}"></script>
   <!-- am kelly JavaScript -->
   <script src="{{asset('admin/js/kelly.js')}}"></script>
   <!-- am maps JavaScript -->
   <script src="{{asset('admin/js/maps.js')}}"></script>
   <!-- am worldLow JavaScript -->
   <script src="{{asset('admin/js/worldLow.js')}}"></script>
   <!-- Raphael-min JavaScript -->
   <script src="{{asset('admin/js/raphael-min.js')}}"></script>
   <!-- Morris JavaScript -->
   <script src="{{asset('admin/js/morris.js')}}"></script>
   <!-- Morris min JavaScript -->
   <script src="{{asset('admin/js/morris.min.js')}}"></script>
   <!-- Flatpicker Js -->
   <script src="{{asset('admin/js/flatpickr.js')}}"></script>
   <!-- Style Customizer -->
   <script src="{{asset('admin/js/style-customizer.js')}}"></script>
   <!-- Chart Custom JavaScript -->
   <script src="{{asset('admin/js/chart-custom.js')}}"></script>
<!-- Music js -->
   <script src="{{asset('admin/js/music-player.js')}}"></script>
   <!-- Music-player js -->
   <script src="{{asset('admin/js/music-player-dashboard.js')}}"></script>
   <!-- Custom JavaScript -->
   <script src="{{asset('admin/js/custom.js')}}"></script>
   
</body>
</html>