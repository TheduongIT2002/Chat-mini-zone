@extends('templates.body.master')
@section('content')
    <div class="row">
        <div class="pt-1 pb-0" id="breadcrumbs-wrapper">
            <hr >
            <!-- Search for small screen-->
            <div class="container">
                <div class="row">
                    <div class="col s12 m6 l6">
                        <h5 class="breadcrumbs-title"><span>User Profile Page</span></h5>
                    </div>
                    <div class="col s12 m6 l6 right-align-md">
                        <ol class="breadcrumbs mb-0">
                            <li class="breadcrumb-item"><a href="index.html">Home</a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Pages</a>
                            </li>
                            <li class="breadcrumb-item active">User Profile Page
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s12">
            <div class="container">
                <div class="section">
                    <div class="row user-profile mt-1 ml-0 mr-0">
                        <img class="responsive-img" alt="" src="template/body/images/gallery/profile-bg.png">
                    </div>
                    <div class="section" id="user-profile">
                        <div class="row">
                            <!-- User Profile Feed -->
                            <div class="col s12 m4 l3 user-section-negative-margin">
                                <div class="row">
                                    <div class="col s12 center-align">
                                        <img class="responsive-img circle z-depth-5" width="120"
                                             src="template/body/images/user/12.jpg" alt="">
                                        <br>
                                        <a class="waves-effect waves-light btn mt-5 border-radius-4"> Follow</a>
                                    </div>
                                </div>
                                <div class="row mt-5">
                                    <div class="col s6">
                                        <h6>Follower</h6>
                                        <h5 class="m-0"><a href="#">540</a></h5>
                                    </div>
                                    <div class="col s6">
                                        <h6>Following</h6>
                                        <h5 class="m-0"><a href="#">128</a></h5>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col s12">
                                        <p class="m-0">Performance</p>
                                        <p class="m-0"><a href="#">56</a> and <a href="#">42</a> reviews</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row user-projects">
                                    <h6 class="col s12">Projects</h6>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/35.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/36.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/37.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/38.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/39.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/40.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/41.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/42.png">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="template/body/images/gallery/43.png">
                                    </div>
                                </div>
                                <hr class="mt-5">
                                <div class="row">
                                    <div class="col s12">
                                        <h6>Boosts</h6>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/1.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Micheal S. Castilleja</p>
                                        </a>
                                        <p class="m-0 amber-text"><span
                                                class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span></p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/11.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Thomas A. Carranza</p>
                                        </a>
                                        <p class="m-0 amber-text"><span
                                                class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span></p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/5.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Micheal Bryant</p>
                                        </a>
                                        <p class="m-0 amber-text"><span
                                                class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span></p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle pb-2">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/8.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Wiley J. Bryant</p>
                                        </a>
                                        <p class="m-0 amber-text"><span
                                                class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span> <span
                                                class="material-icons star-width">star_rate</span>
                                            <span class="material-icons star-width">star_rate</span></p>
                                    </div>
                                </div>
                            </div>
                            <!-- User Post Feed -->
                            <div class="col s12 m8 l6">
                                <div class="row">
                                    <div class="card user-card-negative-margin z-depth-0" id="feed">
                                        <div class="card-content card-border-gray">
                                            <div class="row">
                                                <div class="col s12">
                                                    <h5>Suzanne Martin</h5>
                                                    <p>Senior Designer <span class="amber-text"><span
                                                                class="material-icons star-width vertical-align-middle">star_rate</span>
                                                                <span
                                                                    class="material-icons star-width vertical-align-middle">star_rate</span> <span
                                                                class="material-icons star-width vertical-align-middle">star_rate</span>
                                                                <span
                                                                    class="material-icons star-width vertical-align-middle">star_rate</span> <span
                                                                class="material-icons star-width vertical-align-middle">star_rate</span></span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col s12">
                                                    <ul class="tabs card-border-gray mt-4">
                                                        <li class="tab col m3 s6 p-0"><a href="#test1">
                                                                <i class="material-icons vertical-align-middle">crop_portrait</i>
                                                                Info
                                                            </a></li>
                                                        <li class="tab col m3 s6 p-0"><a class="active" href="#test2">
                                                                <i class="material-icons vertical-align-middle">bookmark_border</i>
                                                                Feed
                                                            </a></li>
                                                        <li class="tab col m3 s6 p-0"><a href="#test3">
                                                                <i class="material-icons vertical-align-middle">date_range</i>
                                                                Agenda
                                                            </a></li>
                                                        <li class="tab col m3 s6 p-0"><a href="#test4">
                                                                <i class="material-icons vertical-align-middle">attach_file</i>
                                                                Resume
                                                            </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="row mt-5">
                                                <div class="col s1 pr-0 circle">
                                                    <a href="#"><img class="responsive-img circle"
                                                                     src="template/body/images/user/12.jpg" alt=""></a>
                                                </div>
                                                <div class="col s11">
                                                    <a href="#">
                                                        <p class="m-0">Suzanne Martin <span><i
                                                                    class="material-icons vertical-align-bottom">access_time</i>
                                                                    1
                                                                    days</span></p>
                                                    </a>
                                                    <div class="row">
                                                        <div class="col s12">
                                                            <div class="card card-border z-depth-2">
                                                                <div class="card-image">
                                                                    <img src="template/body/images/gallery/post-1.png"
                                                                         alt="">
                                                                </div>
                                                                <div class="card-content">
                                                                    <h6 class="font-weight-900 text-uppercase"><a
                                                                            href="#">Designing Services</a></h6>
                                                                    <p>UI/UX & Graphics Design</p>
                                                                </div>
                                                            </div>
                                                            <div class="social-icon">
                                                                <span><i
                                                                        class="material-icons vertical-align-bottom mr-1">favorite_border</i>90</span>
                                                                <i class="material-icons vertical-align-bottom ml-3 mr-1">chat_bubble_outline</i>
                                                                15 <span><i
                                                                        class="material-icons vertical-align-bottom ml-3 mr-1">redo</i> 6</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="mt-5">
                                            <div class="row mt-5">
                                                <div class="col s1 pr-0 circle">
                                                    <a href="#"><img class="responsive-img circle"
                                                                     src="template/body/images/user/12.jpg" alt=""></a>
                                                </div>
                                                <div class="col s11">
                                                    <a href="#">
                                                        <p class="m-0">Suzanne Martin <span><i
                                                                    class="material-icons vertical-align-bottom">access_time</i>
                                                                    5
                                                                    days</span></p>
                                                    </a>
                                                    <div class="row">
                                                        <div class="col s12">
                                                            <div class="card card-border z-depth-2">
                                                                <div class="card-image">
                                                                    <img src="template/body/images/gallery/post-2.png"
                                                                         alt="">
                                                                </div>
                                                                <div class="card-content">
                                                                    <h6 class="font-weight-900 text-uppercase"><a
                                                                            href="#">Australia office hours</a></h6>
                                                                    <p>Working so hard</p>
                                                                </div>
                                                            </div>
                                                            <div class="social-icon">
                                                                <span><i
                                                                        class="material-icons vertical-align-bottom mr-1">favorite_border</i>90</span>
                                                                <i class="material-icons vertical-align-bottom ml-3 mr-1">chat_bubble_outline</i>
                                                                15 <span><i
                                                                        class="material-icons vertical-align-bottom ml-3 mr-1">redo</i> 6</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="mt-5">
                                            <div class="row mt-5">
                                                <div class="col s1 pr-0 circle">
                                                    <a href="#"><img class="responsive-img circle"
                                                                     src="template/body/images/user/7.jpg" alt=""></a>
                                                </div>
                                                <div class="col s11">
                                                    <a href="#">
                                                        <p class="m-0">Luiza Ales <span><i
                                                                    class="material-icons vertical-align-bottom">access_time</i> 10
                                                                    days</span></p>
                                                    </a>
                                                    <div class="row">
                                                        <div class="col s12">
                                                            <div class="card card-border z-depth-2">
                                                                <div class="card-content">
                                                                    <div class="row">
                                                                        <div class="col s2 pr-0 circle">
                                                                            <a href="#"><img
                                                                                    class="responsive-img circle"
                                                                                    src="template/body/images/user/1.jpg"
                                                                                    alt=""></a>
                                                                        </div>
                                                                        <div class="col s10">
                                                                            <a href="#">
                                                                                <h6>Mario Mendez</h6>
                                                                            </a>
                                                                            <p class="m-0 amber-text"><span
                                                                                    class="material-icons star-width">star_rate</span>
                                                                                <span class="material-icons star-width">star_rate</span>
                                                                                <span class="material-icons star-width">star_rate</span>
                                                                                <span class="material-icons star-width">star_rate</span>
                                                                                <span class="material-icons star-width">star_rate</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                    <h6 class="font-weight-900 text-uppercase"><a
                                                                            href="#">Senior Developer</a></h6>
                                                                    <p>When I hear “Senior Developer” I think of someone
                                                                        who has mastered ... When looking at
                                                                        software engineers I see 4 tiers of skills:
                                                                        Luminary, Senior.</p>
                                                                </div>
                                                            </div>
                                                            <div class="social-icon">
                                                                <span><i
                                                                        class="material-icons vertical-align-bottom mr-1">favorite_border</i>90</span>
                                                                <i class="material-icons vertical-align-bottom ml-3 mr-1">chat_bubble_outline</i>
                                                                15 <span><i
                                                                        class="material-icons vertical-align-bottom ml-3 mr-1">redo</i> 6</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Today Highlight -->
                            <div class="col s12 m12 l3 hide-on-med-and-down">
                                <div class="row mt-5">
                                    <div class="col s12">
                                        <h6>Today Highlight</h6>
                                        <img class="responsive-img card-border z-depth-2 mt-2"
                                             src="template/body/images/gallery/post-3.png" alt="">
                                        <p><a href="#">Meeting with clients</a></p>
                                        <p>Crediting isn’t required, but is appreciated and allows photographers to gain
                                            exposure. Copy the text
                                            below or embed a credit badge</p>
                                    </div>
                                </div>
                                <hr class="mt-5">
                                <div class="row">
                                    <div class="col s12">
                                        <h6>Who to follow</h6>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/2.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Frank Goodman</p>
                                        </a>
                                        <p class="m-0 grey-text lighten-3">Senior architect</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/7.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Luiza Ales</p>
                                        </a>
                                        <p class="m-0 grey-text lighten-3">Senior Developer</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/4.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Robbin Drummo</p>
                                        </a>
                                        <p class="m-0 grey-text lighten-3">Graphic Designer</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="template/body/images/user/8.jpg" alt=""></a>
                                    </div>
                                    <div class="col s9">
                                        <a href="#">
                                            <p class="m-0">Myles Steven</p>
                                        </a>
                                        <p class="m-0 grey-text lighten-3">Senior Developer</p>
                                    </div>
                                </div>
                                <hr class="mt-5">
                                <div class="row">
                                    <div class="col s12">
                                        <h6>Latest Updates</h6>
                                        <p class="latest-update">Make Metronic<span class="right"> <a href="#">+480</a> </span>
                                        </p>
                                        <p class="latest-update">Programming Language <span class="right"> <a href="#">+12</a> </span>
                                        </p>
                                        <p class="latest-update">Project completed <span class="right"> <a
                                                    href="#">+570</a> </span></p>
                                        <p class="latest-update">New Customer <span class="right"><a href="#">+120</a> </span>
                                        </p>
                                        <p class="latest-update">Annual Companies<span class="right"> <a
                                                    href="#">+890</a> </span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <aside id="right-sidebar-nav">
                    <div id="slide-out-right" class="slide-out-right-sidenav sidenav rightside-navigation">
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
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="slide-out-right-body row pl-3">
                                <div id="messages" class="col s12 pb-0">
                                    <div class="collection border-none mb-0">
                                        <input class="header-search-input mt-4 mb-2" type="text" name="Search"
                                               placeholder="Search Messages"/>
                                        <ul class="collection right-sidebar-chat p-0 mb-0" id="users">
                                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="template/body/images/avatar/avatar-7.png"
                                                            alt="avatar"/>
                                                        <i></i>
                                                    </span>
                                                <div class="user-content">
                                                    <h6 class="line-height-0">Elizabeth Elliott</h6>
                                                    <p class="medium-small blue-grey-text text-lighten-3 pt-3">Thank
                                                        you</p>
                                                </div>
                                                <span class="secondary-content medium-small">5.00 AM</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide Out Chat -->
                    <ul id="slide-out-chat" class="sidenav slide-out-right-sidenav-chat">
                        <li class="center-align pt-2 pb-2 sidenav-close chat-head">
                            <a href="#!"><i class="material-icons mr-0">chevron_left</i>Elizabeth Elliott</a>
                        </li>
                        <li class="chat-body">
                            <ul class="collection">
                                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                                    <div class="user-content speech-bubble">
                                        <p class="medium-small">hello!</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">How can we help? We're here for you!</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                                    <div class="user-content speech-bubble">
                                        <p class="medium-small">I am looking for the best admin template.?</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">Materialize admin is the responsive materializecss admin
                                            template.</p>
                                    </div>
                                </li>

                                <li class="collection-item display-grid width-100 center-align">
                                    <p>8:20 a.m.</p>
                                </li>

                                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                                    <div class="user-content speech-bubble">
                                        <p class="medium-small">Ohh! very nice</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">Thank you.</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                                    <div class="user-content speech-bubble">
                                        <p class="medium-small">How can I purchase it?</p>
                                    </div>
                                </li>

                                <li class="collection-item display-grid width-100 center-align">
                                    <p>9:00 a.m.</p>
                                </li>

                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">From ThemeForest.</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">Only $24</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                                    <div class="user-content speech-bubble">
                                        <p class="medium-small">Ohh! Thank you.</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                                    <div class="user-content speech-bubble">
                                        <p class="medium-small">I will purchase it for sure.</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">Great, Feel free to get in touch on</p>
                                    </div>
                                </li>
                                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                                    data-target="slide-out-chat">
                                    <div class="user-content speech-bubble-right">
                                        <p class="medium-small">https://pixinvent.ticksy.com/</p>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li class="center-align chat-footer">
                            <form class="col s12" onsubmit="slideOutChat()" action="javascript:void(0);">
                                <div class="input-field">
                                    <input id="icon_prefix" type="text" class="search"/>
                                    <label for="icon_prefix">Type here..</label>
                                    <a onclick="slideOutChat()"><i class="material-icons prefix">send</i></a>
                                </div>
                            </form>
                        </li>
                    </ul>
                </aside>
            </div>
            <div class="content-overlay"></div>
        </div>
    </div>
@endsection
@push('js')
    <script src="{{url('js/body/profile.js')}}"></script>
@endpush
