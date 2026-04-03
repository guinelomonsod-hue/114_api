@php
    // Use hardcoded data OR Auth user if available
    $user = Auth::check() ? Auth::user() : (object)[
        'type' => 'admin',
        'name' => 'Casino, Kent Russell', 
        'email' => 'kent@tcc.edu.ph',
        'profile_photo_url' => asset('images/default-avatar.jpg') // Add default image sa public/images/
    ];
@endphp

<div class="nk-header nk-header-fixed is-light">
    <div class="container-fluid">
        <div class="nk-header-wrap">
            
            <!-- Mobile Logo -->
            <div class="nk-header-brand d-xl-none">
                <a href="/" class="logo-link">
                    <img class="logo-light logo-img" src="{{ asset('images/logo.png') }}" alt="logo">
                    <img class="logo-dark logo-img" src="{{ asset('images/logo.png') }}" alt="logo-dark">
                </a>
            </div>

            <!-- News Ticker -->
            <div class="nk-header-news d-none d-xl-block">
                <div class="nk-news-list">
                    <a class="nk-news-item" href="#">
                        <div class="nk-news-icon">
                            <em class="icon ni ni-card-view"></em>
                        </div>
                        <div class="nk-news-text">
                            <p>Do you know the latest update of {{ date('Y') }}? <span>A overview of our is now available on YouTube</span></p>
                            <em class="icon ni ni-external"></em>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Header Tools -->
            <div class="nk-header-tools">
                <ul class="nk-quick-nav">
                    <li class="dropdown user-dropdown">
                        <a href="#" class="dropdown-toggle me-n1" data-bs-toggle="dropdown">
                            <div class="user-toggle">
                                <div class="user-avatarx sm bg-white">
                                    {{-- FIXED: Safe profile photo with fallback --}}
                                    <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=40&background=2563eb&color=fff' }}"
                                         alt="{{ $user->name }}"
                                         style="width:45px;height:40px;border-radius:50%;object-fit:cover;">
                                    
                                    <div class="user-info d-none d-xl-block">
                                        <div class="user-status user-status-active text-primary" style="text-transform: uppercase;">
                                            {{ strtoupper($user->type ?? 'Manage Account') }}
                                        </div>
                                        <div class="user-name dropdown-indicator" style="text-transform: uppercase;">
                                            {{ $user->name }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>

                        {{-- FIXED: User Dropdown Card --}}
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="user-card">
                                <div class="user-avatar bg-primary">
                                    <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=64&background=2563eb&color=fff' }}"
                                         alt="{{ $user->name }}"
                                         style="width: 64px !important; height: 64px; border-radius: 50%; object-fit: cover;">
                                </div>
                                <div class="user-info">
                                    <span class="lead-text">{{ $user->name }}</span>
                                    <span class="sub-text">{{ $user->email }}</span>
                                    <span class="user-earn">{{ $user->type ?? 'Admin' }}</span>
                                </div>
                            </div>

                            {{-- FIXED: Dropdown Menu --}}
                            <div class="dropdown-inner user-account-info">
                                <h6 class="overline-title-alt">Quick Actions</h6>
                                <div class="dropdown-item-group">
                                    <ul class="link-list">
                                        <li>
                                            <a href="/user/profile">
                                                <em class="icon ni ni-user-alt"></em>
                                                <span>Manage Account Profile</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="dropdown-inner">
                                <ul class="link-list">
                                    <li>
                                        <a class="dark-switch" href="#">
                                            <em class="icon ni ni-sun"></em>
                                            <span>Dark Mode</span>
                                        </a>
                                    </li>
                                    {{-- FIXED: Logout Form --}}
                                    <li>
                                        <a href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); 
                                                   document.getElementById('logout-form').submit();">
                                            <em class="icon ni ni-power"></em>
                                            <span>Log Out</span>
                                        </a>
                                        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="nk-menu-trigger d-xl-none ms-n1">
                <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu">
                    <em class="icon ni ni-menu"></em>
                </a>
            </div>
        </div>
    </div>
</div>