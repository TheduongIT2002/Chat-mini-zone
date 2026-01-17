@extends('templates.pages.master')
@section('content')
    <div class="row">
        <div class="content-wrapper-before blue-grey lighten-5"></div>
        <div class="col s12">
            <div class="container">
                <div class="chat-application">
                    <div class="chat-content-head">
                        <div class="header-details">
                            <h5 class="m-0 sidebar-title"><i class="material-icons app-header-icon text-top">mail_outline</i>
                                Chat</h5>
                        </div>

                    </div>
                    <div class="app-chat">
                        <div class="content-area content-right">
                            <div class="app-wrapper">
                                <!-- Sidebar menu for small screen -->
                                <a href="#" data-target="chat-sidenav" class="sidenav-trigger hide-on-large-only">
                                    <i class="material-icons">menu</i>
                                </a>
                                <!--/ Sidebar menu for small screen -->

                                <div class="card card card-default scrollspy border-radius-6 fixed-width">
                                    <div class="card-content chat-content p-0">
                                        <!-- Sidebar Area -->
                                        <div class="sidebar-left sidebar-fixed animate fadeUp animation-fast">
                                            <div class="sidebar animate fadeUp">
                                                <div class="sidebar-content">
                                                    <div id="sidebar-list"
                                                         class="sidebar-menu chat-sidebar list-group position-relative">
                                                        <div class="sidebar-list-padding app-sidebar" id="chat-sidenav">
                                                            <!-- Sidebar Header -->
                                                            <div class="sidebar-header">
                                                                <div class="row valign-wrapper">
                                                                    <div class="col s2 media-image pr-0">
                                                                        <img src="{{ auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar) }}"
                                                                             alt=""
                                                                             class="circle z-depth-2 responsive-img">
                                                                    </div>
                                                                    <div class="col s10">
                                                                        <p class="m-0 blue-grey-text text-darken-4 font-weight-700">
                                                                            {{auth()->user()->name}}</p>
                                                                        <p class="m-0 info-text">{{auth()->user()->province  ??  ""}}</p>
                                                                    </div>
                                                                </div>
                                                                <span class="option-icon">
                                                                        <i class="material-icons">more_vert</i>
                                                                    </span>
                                                            </div>
                                                            <!--/ Sidebar Header -->

                                                            <!-- Sidebar Search -->
                                                            <div class="sidebar-search animate fadeUp">
                                                                <div class="search-area">
                                                                    <i class="material-icons search-icon">search</i>
                                                                    <input type="text" placeholder="Search Chat"
                                                                           class="app-filter" id="chat_filter">
                                                                </div>
                                                                <div class="add-user">
                                                                    <a href="#">
                                                                        <i class="material-icons mr-2 add-user-icon">person_add</i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <!--/ Sidebar Search -->

                                                            <!-- Sidebar Content List -->
                                                            <div class="sidebar-content sidebar-chat ps ps--active-y">
                                                                <div class="chat-list">
                                                                    @foreach($followingLists as $followingList)
                                                                        @if(areFriends(auth()->user()->id, $followingList->id ))
                                                                            @php
                                                                                // Tính toán is_online dựa trên last_active_time thay vì chỉ dựa vào field is_online
                                                                                $isOnline = false;
                                                                                if ($followingList->last_active_time) {
                                                                                    $lastActive = \Carbon\Carbon::parse($followingList->last_active_time);
                                                                                    $now = \Carbon\Carbon::now();
                                                                                    $diffMinutes = $now->diffInMinutes($lastActive);
                                                                                    // User được coi là online nếu hoạt động trong vòng 5 phút
                                                                                    $isOnline = $diffMinutes < 5;
                                                                                }
                                                                            @endphp
                                                                            <div class="chat-user animate fadeUp delay-{{$followingList->id}}" onclick="loadChat({{$followingList->id}})" data-user-id="{{$followingList->id}}" data-last-active="{{$followingList->last_active_time ? \Carbon\Carbon::parse($followingList->last_active_time)->toIso8601String() : ''}}">
                                                                                <div class="user-section">
                                                                                    <div class="row valign-wrapper">
                                                                                        <div class="col s2 media-image online pr-0">
                                                                                            <span id="avatar-status-{{$followingList->id}}" class="avatar-status{{ $isOnline ? ' avatar-online' : '' }}">
                                                                                                <img
                                                                                                    src="{{ $followingList->avatar == 'uploads/image/avatar_default.png' ? asset($followingList->avatar) : asset('storage/'.$followingList->avatar) }}"
                                                                                                    alt=""
                                                                                                    class="circle z-depth-2 responsive-img"><i></i></span>
                                                                                        </div>
                                                                                        <div class="col s10">
                                                                                            <p class="m-0 blue-grey-text text-darken-4 font-weight-700">
                                                                                                {{$followingList->name}}</p>
                                                                                            <p id="user-status-{{$followingList->id}}" class="m-0 info-text">{{$isOnline ? 'Đang hoạt động' : 'không hoạt động'}}</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="info-section">
                                                                                    <div class="star-timing">
                                                                                        <div class="time" id="user-time-{{$followingList->id}}">
                                                                                            @if($followingList->last_active_time)
                                                                                                @php
                                                                                                    $lastActive = \Carbon\Carbon::parse($followingList->last_active_time);
                                                                                                    $now = \Carbon\Carbon::now();
                                                                                                    $diffMinutes = $now->diffInMinutes($lastActive);
                                                                                                    $diffHours = $now->diffInHours($lastActive);
                                                                                                    $diffDays = $now->diffInDays($lastActive);
                                                                                                @endphp
                                                                                                @if($diffMinutes < 1)
                                                                                                    <span>Vừa xong</span>
                                                                                                @elseif($diffMinutes < 60)
                                                                                                    <span>{{ $diffMinutes }} phút trước</span>
                                                                                                @elseif($diffHours < 24)
                                                                                                    <span>{{ $diffHours }} giờ trước</span>
                                                                                                @elseif($diffDays == 1)
                                                                                                    <span>Hôm qua {{ $lastActive->format('H:i') }}</span>
                                                                                                @elseif($diffDays < 7)
                                                                                                    <span>{{ $diffDays }} ngày trước</span>
                                                                                                @else
                                                                                                    <span>{{ $lastActive->format('d/m H:i') }}</span>
                                                                                                @endif
                                                                                            @else
                                                                                                <span>--</span>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                    @if($followingList->unread_count > 0)
                                                                                        <span class="badge badge pill red">{{ $followingList->unread_count }}</span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        @endif

                                                                    @endforeach
                                                                </div>

                                                                <div class="no-data-found">
                                                                    <h6 class="center">No Results Found</h6>
                                                                </div>
                                                                <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                                                    <div class="ps__thumb-x" tabindex="0"
                                                                         style="left: 0px; width: 0px;"></div>
                                                                </div>
                                                                <div class="ps__rail-y"
                                                                     style="top: 0px; height: 451px; right: 0px;">
                                                                    <div class="ps__thumb-y" tabindex="0"
                                                                         style="top: 0px; height: 327px;"></div>
                                                                </div>
                                                            </div>
                                                            <!--/ Sidebar Content List -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--/ Sidebar Area -->

                                        <!-- Content Area -->
                                        <div class="chat-content-area animate fadeUp">

                                        </div>
                                        <!--/ Content Area -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- START RIGHT SIDEBAR NAV -->
                <aside id="right-sidebar-nav">
                    <div id="slide-out-right"
                         class="slide-out-right-sidenav sidenav rightside-navigation right-aligned">
                        <div class="row">
                            <div class="slide-out-right-title">
                                <div class="col s12 border-bottom-1 pb-0 pt-1">
                                    <div class="row">
                                        <div class="col s2 pr-0 center">
                                            <i class="material-icons vertical-text-middle"><a href="#"
                                                                                              class="sidenav-close">clear</a></i>
                                        </div>
                                        <div class="col s10 pl-0">
                                            <ul class="tabs">
                                                <li class="tab col s4 p-0">
                                                    <a href="#messages" class="active">
                                                        <span>Messages</span>
                                                    </a>
                                                </li>
                                                <li class="tab col s4 p-0">
                                                    <a href="#settings">
                                                        <span>Settings</span>
                                                    </a>
                                                </li>
                                                <li class="tab col s4 p-0">
                                                    <a href="#activity">
                                                        <span>Activity</span>
                                                    </a>
                                                </li>
                                                <li class="indicator" style="left: 0px; right: 188px;"></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="slide-out-right-body row pl-3 ps ps--active-y">
                                <div id="messages" class="col s12 pb-0 active">
                                    <div class="collection border-none mb-0">
                                        <input class="header-search-input mt-4 mb-2" type="text" name="Search"
                                               placeholder="Search Messages">
                                        <ul class="collection right-sidebar-chat p-0 mb-0">
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-7.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Elizabeth Elliott</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Thank
                                                        you</p>
                                                </div>
                                                <span class="secondary-content medium-small">5.00 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-1.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Mary Adams</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Hello
                                                        Boo</p>
                                                </div>
                                                <span class="secondary-content medium-small">4.14 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-off avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-2.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Caleb Richards</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Hello
                                                        Boo</p>
                                                </div>
                                                <span class="secondary-content medium-small">4.14 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-3.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Caleb Richards</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Keny
                                                        !</p>
                                                </div>
                                                <span class="secondary-content medium-small">9.00 PM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-4.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">June Lane</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Ohh
                                                        God</p>
                                                </div>
                                                <span class="secondary-content medium-small">4.14 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-off avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-5.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Edward Fletcher</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Love
                                                        you</p>
                                                </div>
                                                <span class="secondary-content medium-small">5.15 PM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-6.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Crystal Bates</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Can
                                                        we</p>
                                                </div>
                                                <span class="secondary-content medium-small">8.00 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-off avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-7.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Nathan Watts</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">
                                                        Great!</p>
                                                </div>
                                                <span class="secondary-content medium-small">9.53 PM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-off avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-8.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Willard Wood</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Do it</p>
                                                </div>
                                                <span class="secondary-content medium-small">4.20 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-1.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Ronnie Ellis</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Got
                                                        that</p>
                                                </div>
                                                <span class="secondary-content medium-small">5.20 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-9.png')}}" alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Daniel Russell</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Thank
                                                        you</p>
                                                </div>
                                                <span class="secondary-content medium-small">12.00 AM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-off avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-10.png')}}"
                                                            alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Sarah Graves</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Okay
                                                        you</p>
                                                </div>
                                                <span class="secondary-content medium-small">11.14 PM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-off avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-11.png')}}"
                                                            alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Andrew Hoffman</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Can
                                                        do</p>
                                                </div>
                                                <span class="secondary-content medium-small">7.30 PM</span>
                                            </li>
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="{{asset('template/body/images/avatar/avatar-12.png')}}"
                                                            alt="avatar">
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Camila Lynch</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Leave
                                                        it</p>
                                                </div>
                                                <span class="secondary-content medium-small">2.00 PM</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div id="settings" class="col s12" style="display: none;">
                                    <p class="setting-header mt-8 mb-3 ml-5 font-weight-900">GENERAL SETTINGS</p>
                                    <ul class="collection border-none">
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Notifications</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input checked="" type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Show recent activity</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Show recent activity</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Show Task statistics</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Show your emails</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Email Notifications</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input checked="" type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <p class="setting-header mt-7 mb-3 ml-5 font-weight-900">SYSTEM SETTINGS</p>
                                    <ul class="collection border-none">
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>System Logs</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Error Reporting</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Applications Logs</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input checked="" type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Backup Servers</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="collection-item border-none">
                                            <div class="m-0">
                                                <span>Audit Logs</span>
                                                <div class="switch right">
                                                    <label>
                                                        <input type="checkbox">
                                                        <span class="lever"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div id="activity" class="col s12" style="display: none;">
                                    <div class="activity">
                                        <p class="mt-5 mb-0 ml-5 font-weight-900">SYSTEM LOGS</p>
                                        <ul class="widget-timeline mb-0">
                                            <li class="timeline-items timeline-icon-green active">
                                                <div class="timeline-time">Today</div>
                                                <h6 class="timeline-title">Homepage mockup design</h6>
                                                <p class="timeline-text">Melissa liked your activity.</p>
                                                <div class="timeline-content orange-text">Important</div>
                                            </li>
                                            <li class="timeline-items timeline-icon-cyan active">
                                                <div class="timeline-time">10 min</div>
                                                <h6 class="timeline-title">Melissa liked your activity Drinks.</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content green-text">Resolved</div>
                                            </li>
                                            <li class="timeline-items timeline-icon-red active">
                                                <div class="timeline-time">30 mins</div>
                                                <h6 class="timeline-title">12 new users registered</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content">
                                                    <img src="{{asset('template/body/images/icon/pdf.png')}}" alt="document"
                                                         height="30" width="25" class="mr-1">Registration.doc
                                                </div>
                                            </li>
                                            <li class="timeline-items timeline-icon-indigo active">
                                                <div class="timeline-time">2 Hrs</div>
                                                <h6 class="timeline-title">Tina is attending your activity</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content">
                                                    <img src="{{asset('template/body/images/icon/pdf.png')}}" alt="document"
                                                         height="30" width="25" class="mr-1">Activity.doc
                                                </div>
                                            </li>
                                            <li class="timeline-items timeline-icon-orange">
                                                <div class="timeline-time">5 hrs</div>
                                                <h6 class="timeline-title">Josh is now following you</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content red-text">Pending</div>
                                            </li>
                                        </ul>
                                        <p class="mt-5 mb-0 ml-5 font-weight-900">APPLICATIONS LOGS</p>
                                        <ul class="widget-timeline mb-0">
                                            <li class="timeline-items timeline-icon-green active">
                                                <div class="timeline-time">Just now</div>
                                                <h6 class="timeline-title">New order received urgent</h6>
                                                <p class="timeline-text">Melissa liked your activity.</p>
                                                <div class="timeline-content orange-text">Important</div>
                                            </li>
                                            <li class="timeline-items timeline-icon-cyan active">
                                                <div class="timeline-time">05 min</div>
                                                <h6 class="timeline-title">System shutdown.</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content blue-text">Urgent</div>
                                            </li>
                                            <li class="timeline-items timeline-icon-red">
                                                <div class="timeline-time">20 mins</div>
                                                <h6 class="timeline-title">Database overloaded 89%</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content">
                                                    <img src="{{asset('template/body/images/icon/pdf.png')}}" alt="document"
                                                         height="30" width="25" class="mr-1">Database-log.doc
                                                </div>
                                            </li>
                                        </ul>
                                        <p class="mt-5 mb-0 ml-5 font-weight-900">SERVER LOGS</p>
                                        <ul class="widget-timeline mb-0">
                                            <li class="timeline-items timeline-icon-green active">
                                                <div class="timeline-time">10 min</div>
                                                <h6 class="timeline-title">System error</h6>
                                                <p class="timeline-text">Melissa liked your activity.</p>
                                                <div class="timeline-content red-text">Error</div>
                                            </li>
                                            <li class="timeline-items timeline-icon-cyan">
                                                <div class="timeline-time">1 min</div>
                                                <h6 class="timeline-title">Production server down.</h6>
                                                <p class="timeline-text">Here are some news feed interactions
                                                    concepts.</p>
                                                <div class="timeline-content blue-text">Urgent</div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                    <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                                </div>
                                <div class="ps__rail-y" style="top: 0px; height: 911px; right: 0px;">
                                    <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 657px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
                <!-- END RIGHT SIDEBAR NAV -->
            </div>
            <div class="content-overlay"></div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        var routeSendMessage = "{{route('chat.message')}}"
        var routeLoadChat = "{{route('users.load-chat', ':userId')}}"
        var routeUpdateActivity = "{{route('users.update-activity')}}"
    </script>


    <script src="{{url('js/body/chat.js')}}"></script>
    <script src="{{ mix('js/app.js') }}"></script>
@endpush
