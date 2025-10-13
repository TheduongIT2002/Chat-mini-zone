@extends('templates.pages.master')
@section('content')
    <div class="row">

        <div class="col s12">
            <div class="container">
                <div class="section">
                    <div class="row user-profile mt-1 ml-0 mr-0">
                        <img class="responsive-img" alt="" src="{{ asset('template/body/images/gallery/profile-bg.png') }}">
                    </div>
                    <div class="section" id="user-profile">
                        <div class="row">
                            <!-- User Profile Feed -->
                            <div class="col s12 m4 l3 user-section-negative-margin">
                                <div class="row">
                                    <div class="col s12 center-align">
                                        <img class="responsive-img circle z-depth-5" width="120"
                                             src="{{ asset('template/body/images/user/12.jpg') }}" alt="">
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
                                             src="{{ asset('template/body/images/gallery/35.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/36.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/37.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/38.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/39.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/40.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/41.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/42.png') }}">
                                    </div>
                                    <div class="col s4">
                                        <img class="responsive-img photo-border mt-10" alt=""
                                             src="{{ asset('template/body/images/gallery/43.png') }}">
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
                                                    <h5>{{$user->name}}</h5>
                                                    <p>{{$user->user_id}} </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col s12">
                                                    <ul class="tabs card-border-gray mt-4">
                                                        <li class="tab col m3 s6 p-0"><a  href="#test1">
                                                                <i class="material-icons vertical-align-middle">bookmark_border</i>
                                                                Bài đăng
                                                            </a></li>
                                                        <li class="tab col m3 s6 p-0"><a class="active" href="#test2">
                                                                <i class="material-icons vertical-align-middle">crop_portrait</i>
                                                                Hồ sơ
                                                            </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-content" id="test1">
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
                                           <div class="tab-content" id="test2">
                                               <div>
                                                   <div class="row">
                                                       <div class="col l12 s12">
                                                           <!-- tabs content -->
                                                           <div id="general">
                                                                <div class="card-panel">
                                                                    <div class="image-upload-section">
                                                                        <div id="imagePreview" class="d-none">
                                                                            <h2>🖼️ Image Preview:</h2>
                                                                            <img id="previewImg" src="" alt="Preview of the uploaded image">
                                                                        </div>
                                                                        <div class="media-body">
                                                                            <div class="general-action-btn">
                                                                                <button type="button" id="select-files" class="btn indigo" onclick="document.getElementById('upfile').click()">
                                                                                    <i class="material-icons left">cloud_upload</i>
                                                                                    <span>Upload Avatar</span>
                                                                                </button>
                                                                                <button type="button" class="btn btn-light-pink" onclick="resetImage()">
                                                                                    <i class="material-icons left">refresh</i>
                                                                                    <span>Reset</span>
                                                                                </button>
                                                                            </div>
                                                                            <small>📁 Allowed JPG, GIF or PNG. Max size of 800kB</small>
                                                                            <div class="upfilewrapper">
                                                                                <input id="upfile" name="avatar" type="file" accept="image/*" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                   <div class="divider mb-1 mt-1"></div>
                                                                   <form id="frm_update_profile"  onsubmit="event.preventDefault(); return updateProfile();" method="post" enctype="multipart/form-data">
                                                                       @csrf
                                                                       <div class="row">
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <label for="uname">Tên</label>
                                                                                   <input type="text" id="name" name="name" value="{{auth()->user()->name ?? ""}}" data-error=".errorTxt1">
                                                                                   <small class="errorTxt1"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <label for="name">Ngày sinh</label>
                                                                                   <input id="birthday" name="birthday" type="date" value="{{auth()->user()->birthday ?? ""}}" data-error=".errorTxt2">
                                                                                   <small class="errorTxt2"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <label for="email">E-mail</label>
                                                                                   <input id="email" type="email" disabled name="email" value="{{auth()->user()->email ?? ""}}" data-error=".errorTxt3">
                                                                                   <small class="errorTxt3"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <input id="phone" type="number" name="phone" value="{{auth()->user()->phone ?? ""}}">
                                                                                   <label for="company">Số điện thoại</label>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                   <input id="user_id" type="text" name="user_id"  value="{{auth()->user()->user_id ?? ""}}">
                                                                                   <label for="user_id">ID</label>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="">
                                                                                   <select
                                                                                       id="province"
                                                                                       name="province"
                                                                                       class=""
                                                                                       data-allow-clear="true">
                                                                                       <option>Chọn tỉnh/thành</option>
                                                                                   </select>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                                 <div class="form-floating form-floating-outline">
                                                                                      <select
                                                                                        id="district"
                                                                                        name="district"
                                                                                        class="select2 form-select form-select"
                                                                                        data-allow-clear="true">
                                                                                        <option>Chọn quận/huyện</option>
                                                                                      </select>
                                                                                 </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                                 <div class="form-floating form-floating-outline">
                                                                                      <select
                                                                                        id="ward"
                                                                                        name="ward"
                                                                                        class="select2 form-select form-select"
                                                                                        data-allow-clear="true">
                                                                                        <option>Chọn xã/phường</option>
                                                                                      </select>
                                                                                 </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="form-floating form-floating-outline">
                                                                                      <input id="address" type="text" placeholder="Địa chỉ" value="{{auth()->user()->address ?? ""}}">
                                                                                 </div>
                                                                           </div>
                                                                           <div class="col s12 display-flex justify-content-end form-action">
                                                                               <button type="submit" class="btn indigo waves-effect waves-light mr-2">
                                                                                  Lưu thay đổi
                                                                               </button>
                                                                           </div>
                                                                       </div>
                                                                   </form>
                                                               </div>
                                                           </div>
                                                           <div id="change-password">
                                                               <div class="card-panel">
                                                                   <form class="paaswordvalidate">
                                                                       <div class="row">
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                   <input id="oldpswd" name="oldpswd" type="password" data-error=".errorTxt4">
                                                                                   <label for="oldpswd">Mật khẩu cũ</label>
                                                                                   <small class="errorTxt4"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                   <input id="newpswd"  name="newpswd" type="password" data-error=".errorTxt5">
                                                                                   <label for="newpswd">Mật khẩu mới</label>
                                                                                   <small class="errorTxt5"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                   <input id="repswd" onpaste="return false" type="password" name="repswd" data-error=".errorTxt6">
                                                                                   <label for="repswd">Nhập lại mật khẩu mới</label>
                                                                                   <small class="errorTxt6"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s12 display-flex justify-content-end form-action">
                                                                               <button type="submit" class="btn indigo waves-effect waves-light mr-1">Lưu thay đổi</button>
                                                                           </div>
                                                                       </div>
                                                                   </form>
                                                               </div>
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
            </div>
            <div class="content-overlay"></div>
        </div>
    </div>
@endsection
@push('js')
    <script src="{{asset('js/body/profile.js')}}"></script>
    <script src="{{ mix('js/app.js') }}"></script>

    <script>
        var district_db = @json(auth()->user()->district);
        var province_db = @json(auth()->user()->province);
        var ward_db = @json(auth()->user()->ward);
    </script>

@endpush
