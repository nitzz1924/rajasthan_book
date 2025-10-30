 <!-- Sidebar Start -->
 <div class="sidebar pe-4 pb-3">
     <nav class="navbar bg-secondary navbar-dark">
         <a href="{{route('user.dashboard')}}" class="navbar-brand mx-4 mb-3 logo-main">
             <h3 class="text-primary">User Panel</h3>
         </a>
         <div class="d-flex align-items-center ms-4 mb-4 header-left-profile">
             {{-- <div class="position-relative">
                 <img class="rounded-circle" src="assets/images/user.jpg" alt="avatar-img">
                 <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
             </div> --}}
             <div class="ms-3">
                 <h6 class="mb-0">{{ Auth::guard('customer')->check() ? ucfirst(Auth::guard('customer')->user()->username) : 'Guest User' }}</h6>
                 <span>User</span>
             </div>
         </div>
         <div class="navbar-nav w-100">
             <a href="{{route('user.dashboard')}}" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Quizzes</a>
             {{-- <div class="nav-item dropdown">
                 <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Pages</a>
                 <div class="dropdown-menu bg-transparent border-0">
                     <a href="signin.html" class="dropdown-item">Sign In</a>
                     <a href="signup.html" class="dropdown-item">Sign Up</a>
                     <a href="404.html" class="dropdown-item">404 Error</a>
                     <a href="blank.html" class="dropdown-item">Blank Page</a>
                 </div>
             </div> --}}
         </div>
     </nav>
 </div>
 <!-- Sidebar End -->
