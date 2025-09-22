   <ul class="navbar-nav ml-auto">
       <li class="nav-item">
           <a class="nav-link" data-widget="fullscreen" href="#" role="button">
               <i class="fas fa-expand-arrows-alt"></i>
           </a>
       </li>
       <li class="nav-item dropdown">
           <a class="nav-link p-0 pr-3" data-toggle="dropdown" href="#">
               <img src="{{ asset('admin/img/avatar5.png') }}" class='img-circle elevation-2' width="40"
                   height="40" alt="">
           </a>
           <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3">
               <h4 class="h4 mb-0"><strong>Mohit Singh</strong></h4>
               <div class="mb-3">example@example.com</div>
               <div class="dropdown-divider"></div>
               <a href="#" class="dropdown-item">
                   <i class="fas fa-user-cog mr-2"></i> Settings
               </a>
               <div class="dropdown-divider"></div>
               <a href="#" class="dropdown-item">
                   <i class="fas fa-lock mr-2"></i> Change Password
               </a>
               <div class="dropdown-divider"></div>
               <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
                   @csrf
                   <button type="button" onclick="confirmLogout()"
                       class="dropdown-item py-2 d-flex align-items-center text-dark bg-transparent border-0">
                       <i class="fa-solid fa-right-from-bracket me-3 text-danger"></i> Logout
                   </button>
               </form>

               <script>
                   function confirmLogout() {
                       Swal.fire({
                           title: 'Are you sure?',
                           text: 'You want to logout!',
                           icon: 'warning',
                           showCancelButton: true,
                           confirmButtonColor: '#3085d6',
                           cancelButtonColor: '#d33',
                           confirmButtonText: 'Yes, logout!'
                       }).then((result) => {
                           if (result.isConfirmed) {
                               document.getElementById('logout-form').submit(); // ✅ yeh important hai
                           }
                       });
                   }
               </script>
               @if (session('logout_success'))
                   <script>
                       Swal.fire({
                           icon: 'success',
                           title: 'Welcome',
                           text: 'You have been logged out successfully.',
                           confirmButtonColor: '#6c5ce7'
                       });
                   </script>
               @endif

           </div>
       </li>
   </ul>
