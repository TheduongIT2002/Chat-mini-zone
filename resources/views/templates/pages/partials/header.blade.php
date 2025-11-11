<header class="page-topbar" id="header">
    <div class="navbar">
        <nav class="navbar-main navbar-color nav-collapsible sideNav-lock navbar-dark gradient-45deg-light-blue-cyan" style="height: 100px;">
            <div class="nav-wrapper">
                <ul class="left">
                    <li class="hide-on-small-only">
                        <img src="{{asset('uploads/logo/icon-logo.jpg')}}" alt="materialize logo" style="width: 100px; border-radius: 30%; padding: 10px 10px">
                    </li>
                </ul>
                <div style="width: 800px" class="header-search-wrapper hide-on-med-and-down"><i class="material-icons">search</i>
                    <input class="header-search-input z-depth-2" type="text" name="Search" placeholder="{{ __('body.search') }}" data-search="template-list">
                    <ul class="search-list collection display-none"></ul>
                </div>
                <ul class="navbar-list right" style="padding: 20px 10px ">
                    <li class="dropdown-language"><a class="waves-effect waves-block waves-light translation-button"
                                                     href="javascript:void(0);" data-target="translation-dropdown"><span
                                class="flag-icon flag-icon-{{ app()->getLocale() == 'en' ? 'gb' : 'vn' }}"></span></a></li>
                    <li class="hide-on-med-and-down"><a class="waves-effect waves-block waves-light toggle-fullscreen"
                                                        href="javascript:void(0);"><i class="material-icons">settings_overscan</i></a>
                    </li>
                    <li class="hide-on-large-only"><a class="waves-effect waves-block waves-light search-button"
                                                      href="javascript:void(0);"><i
                                class="material-icons">search </i></a></li>
                <li><a class="waves-effect waves-block waves-light notification-button" href="javascript:void(0);"
                       data-target="notifications-dropdown"><i class="material-icons">notifications_none<small
                                class="notification-badge orange accent-3" id="notification-count">0</small></i></a></li>
                    <li><a class="waves-effect waves-block waves-light profile-button" href="javascript:void(0);"
                           data-target="profile-dropdown"><span class="avatar-status avatar-online"><img
                                    src="{{ auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar) }}" alt="avatar"><i></i></span></a></li>
                    <li><a class="waves-effect waves-block waves-light" href="{{route('posts.newsfeed')}}"><i class="material-icons dp48">dynamic_feed</i></a></li>
                    <li><a class="waves-effect waves-block waves-light" href="{{route('users.chat')}}"
                           data-target="slide-out-right"><i class="material-icons dp48">chat</i></a></li>
                </ul>
                <!-- translation-button-->
                <ul class="dropdown-content" id="translation-dropdown">
                    <li class="dropdown-item">
                        <a class="grey-text text-darken-1 language-switch-link {{ app()->getLocale() == 'en' ? 'active' : '' }}" 
                           href="{{ route('language.switch', 'en') }}"
                           data-locale="en">
                            <i class="flag-icon flag-icon-gb"></i> {{__('body.english')}}
                        </a>
                    </li>
                    <li class="dropdown-item">
                        <a class="grey-text text-darken-1 language-switch-link {{ app()->getLocale() == 'vi' ? 'active' : '' }}" 
                           href="{{ route('language.switch', 'vi') }}"
                           data-locale="vi">
                            <i class="flag-icon flag-icon-vn"></i> {{__('body.vietnamese')}}
                        </a>
                    </li>
                </ul>
                
                <script>
                // Clear translations cache khi đổi ngôn ngữ
                $(document).on('click', '.language-switch-link', function(e) {
                    // Clear localStorage cache
                    localStorage.removeItem('translations');
                    localStorage.removeItem('translations_timestamp');
                    localStorage.removeItem('translations_locale');
                    console.log('Translations cache cleared for language switch');
                });
                </script>
                <!-- notifications-dropdown-->
                <ul class="dropdown-content" id="notifications-dropdown" style="width: 400px; max-height: 500px; overflow-y: auto;">
                    <li>
                        <h6>{{ __('body.notifications') }}
                            <span class="new badge orange accent-3" id="dropdown-badge" style="display: none;">0</span>
                        </h6>
                    </li>
                    <li class="divider"></li>
                    
                    <!-- Loading State -->
                    <li id="notifications-loading" class="display-none" style="text-align: center; padding: 20px;">
                        <div class="preloader-wrapper small active">
                            <div class="spinner-layer spinner-blue-only">
                                <div class="circle-clipper left">
                                    <div class="circle"></div>
                                </div>
                                <div class="gap-patch">
                                    <div class="circle"></div>
                                </div>
                                <div class="circle-clipper right">
                                    <div class="circle"></div>
                                </div>
                            </div>
                        </div>
                    </li>
                    
                    <!-- Empty State -->
                    <li id="notifications-empty" class="display-none" style="text-align: center; padding: 30px;">
                        <i class="material-icons grey-text" style="font-size: 48px;">notifications_none</i>
                        <p class="grey-text">{{__('body.no_notifications')}}</p>
                    </li>
                    
                    <!-- Notifications List -->
                    <div id="notifications-list">
                        <!-- Notifications will be loaded here by JavaScript -->
                    </div>
                    
                    <!-- View All Button -->
                    <li class="divider"></li>
                    <li style="text-align: center; padding: 10px;">
                        <a href="{{ route('users.notifications') }}" class="waves-effect waves-light btn-small blue">
                            {{__('body.view_all_notifications')}}
                        </a>
                    </li>
                </ul>
                
                <!-- profile-dropdown-->
                <ul class="dropdown-content" id="profile-dropdown">
                    <li><a class="grey-text text-darken-1" href="{{route('users.profile')}}"><i class="material-icons">person_outline</i> {{__('body.profile')}}
                        </a></li>
                    <li><a class="grey-text text-darken-1" href="{{route('users.chat')}}"><i class="material-icons">chat_bubble_outline</i> {{__('body.chat')}}
                        </a></li>
                    <li class="divider"></li>
                    <li><a class="grey-text text-darken-1" href="{{route('logout')}}"><i class="material-icons">keyboard_tab</i>{{__('body.logout')}}
                        </a></li>
                </ul>
            </div>
            <nav class="display-none search-sm">
                <div class="nav-wrapper">
                    <form id="navbarForm">
                        <div class="input-field search-input-sm">
                            <input class="search-box-sm" type="search" required="" id="search"
                                   placeholder="Explore Materialize" data-search="template-list">
                            <label class="label-icon" for="search"><i
                                    class="material-icons search-sm-icon">search</i></label><i
                                class="material-icons search-sm-close">close</i>
                            <ul class="search-list collection search-list-sm display-none"></ul>
                        </div>
                    </form>
                </div>
            </nav>

        </nav>
        <!-- BEGIN: Horizontal nav start-->

    </div>

</header>
