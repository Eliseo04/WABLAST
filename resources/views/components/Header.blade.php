 <!--**********************************
            Nav header start
        ***********************************-->
 <div class="nav-header">
     <a href="{{ url('/Index') }}" class="brand-logo">

         {{-- Logo --}}
         <div class="logo-abbr">
             <img src="{{ asset('VORA') }}/images/Logona.png" alt="WABLAST Logo" class="logo-icon">
         </div>

         {{-- Logo ketika sidebar diperlebar --}}
         <div class="brand-title">
             <img src="{{ asset('VORA') }}/images/Logona-text.png" alt="WABLAST" class="logo-text">
         </div>

     </a>

     <div class="nav-control">
         <div class="hamburger">
             <span class="line"></span>
             <span class="line"></span>
             <span class="line"></span>
         </div>
     </div>

 </div>
 <!--**********************************
            Nav header end
        ***********************************-->



 <!--**********************************
            Header start
        ***********************************-->
 <div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">

                {{-- Header Left --}}
                <div class="header-left">
                    <div class="dashboard_bar">
                        @switch(Route::currentRouteName())

                            @case('dashboard')
                                Dashboard
                                @break

                            @case('kontak')
                                Kontak
                                @break

                            @case('broadcast')
                                Broadcast
                                @break

                            @case('riwayat')
                                Riwayat
                                @break

                            @case('profile')
                                Profile
                                @break

                            @case('settings.index')
                                Pengaturan
                                @break

                            @default
                                Dashboard

                        @endswitch
                    </div>
                </div>

                {{-- Header Right --}}
                <ul class="navbar-nav header-right">

                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link"
                           href="javascript:void(0);"
                           role="button"
                           data-bs-toggle="dropdown">

                            <img src="{{ auth('admin')->user()->avatar
                                ? asset('storage/' . auth('admin')->user()->avatar)
                                : asset('VORA/images/profile/17.jpg') }}"
                                width="20"
                                alt="Avatar">

                            <div class="header-info">
                                <span class="text-black">
                                    {{ auth('admin')->user()->name ?? auth('admin')->user()->username }}
                                </span>
                                <p class="fs-12 mb-0">Super Admin</p>
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">

                            <a href="{{ url('/Profile') }}" class="dropdown-item ai-icon">
                                <svg id="icon-user1"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="text-primary"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span class="ms-2">Profile</span>
                            </a>

                            <a href="{{ url('/Settings') }}" class="dropdown-item ai-icon">
                                <i class="flaticon-381-settings-6"></i>
                                <span class="ms-2">Setting</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf

                                <button type="submit"
                                    class="dropdown-item ai-icon border-0 bg-transparent text-start w-100">

                                    <svg id="icon-logout"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="text-danger"
                                        width="18"
                                        height="18"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>

                                    <span class="ms-2">Logout</span>

                                </button>
                            </form>

                        </div>
                    </li>

                </ul>

            </div>
        </nav>
    </div>
</div><!--**********************************
                    Header end ti-comment-alt
                ***********************************-->
 <style>
     .nav-control .hamburger .line {
         background-color: #25d366 !important;
         transition: background-color 0.25s ease-in-out;
     }

     .nav-control .hamburger:hover .line {
         background-color: #128c3e !important;
     }

     .dropdown-menu button.dropdown-item {
         outline: none;
     }

     .dropdown-menu button.dropdown-item:hover {
         background-color: #f8f9fa;
     }
 </style>
