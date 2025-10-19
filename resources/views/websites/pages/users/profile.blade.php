@extends('templates.pages.master')
@section('content')
    <div class="row">

        <div class="col s12">
            <div class="container">
                <div class="section">
                    <div class="row user-profile mt-1 ml-0 mr-0">
                        <img class="responsive-img" alt="Profile Banner" src="{{ auth()->user()->banner ? asset('storage/'.auth()->user()->banner) : asset('template/body/images/gallery/profile-bg.png') }}">
                        
                        <!-- Banner Actions -->
                        <div class="banner-actions">
                            <button class="banner-action-btn" onclick="editBanner()">
                                <i class="material-icons">edit</i>
                                <span class="hide-on-small-only">Chỉnh sửa</span>
                            </button>
                            <button class="banner-action-btn" onclick="viewBanner()">
                                <i class="material-icons">fullscreen</i>
                                <span class="hide-on-small-only">Xem</span>
                            </button>
                        </div>
                        
                        
                        <!-- Banner Upload Overlay (hiển thị khi hover) -->
                        <div class="banner-upload-overlay" onclick="triggerBannerUpload()">
                            <div class="upload-text">
                                <i class="material-icons">cloud_upload</i>
                                Thay đổi ảnh bìa
                            </div>
                        </div>
                        
                        <!-- Hidden file input for banner upload -->
                        <input type="file" id="banner-upload-input" accept="image/*" style="display: none;" onchange="handleBannerUpload(this)">
                    </div>
                    <div class="section" id="user-profile">
                        <!-- Hidden data for JavaScript -->
                        <div id="user-profile-data" data-user-id="{{ auth()->id() }}" style="display: none;"></div>
                        
                        <div class="row">
                            <!-- User Profile Feed -->
                            <div class="col s12 m4 l3 user-section-negative-margin">
                                <div class="row">
                                    <div class="col s12 center-align">
                                        <img class="responsive-img circle z-depth-5" width="120"
                                             src="{{ auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar) }}" alt="">
                                        <br>
                                        <a class="waves-effect waves-light btn mt-5 border-radius-4">{{ __('body.follow') }}</a>
                                    </div>
                                </div>
                                <div class="row mt-5">
                                    <div class="col s6">
                                        <h6>{{ __('body.follower') }}</h6>
                                        <h5 class="m-0"><a href="#">540</a></h5>
                                    </div>
                                    <div class="col s6">
                                        <h6>{{ __('body.following') }}</h6>
                                        <h5 class="m-0"><a href="#">128</a></h5>
                                    </div>
                                </div>
                                <hr>
                                <div class="row user-projects">
                                    <h6 class="col s12">{{ __('body.projects') }}</h6>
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
                                        <h6>{{ __('body.boosts') }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="{{asset('template/body/images/user/1.jpg')}}" alt=""></a>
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
                                                         src="{{asset('template/body/images/user/11.jpg')}}" alt=""></a>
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
                                                         src="{{asset('template/body/images/user/5.jpg')}}" alt=""></a>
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
                                                         src="{{asset('template/body/images/user/8.jpg')}}" alt=""></a>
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
                                                        <li class="tab col m3 s6 p-0" class="active"><a  href="#posts">
                                                                <i class="material-icons vertical-align-middle">bookmark_border</i>
                                                                {{ __('body.post') }}
                                                            </a></li>
                                                        <li class="tab col m3 s6 p-0"><a class="" href="#profile">
                                                                <i class="material-icons vertical-align-middle">crop_portrait</i>
                                                                {{ __('body.profile') }}
                                                            </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-content" id="posts">
                                                <!-- Create Post Form -->
                                                <div class="card mt-3">
                                                    <div class="card-content">
                                                        <div class="row mb-0">
                                                            <div class="col s12">
                                                                <div class="input-field">
                                                                    <textarea id="post-content" class="materialize-textarea" placeholder="Bạn đang nghĩ gì?"></textarea>
                                                                    </div>
                                                                    </div>
                                                                </div>
                                                        
                                                        <!-- ảnh preview  -->
                                                        <div id="post-images-preview" class="row" style="display: none;">
                                                            <div class="col s12">
                                                                <div id="preview-container" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                                    <!-- Image previews will be added here -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Quyền riêng tư, bạn bè, công khai -->
                                                        <div class="row mb-0">
                                                            <div class="col s12 m6">
                                                                <div class="input-field">
                                                                    <select id="post-visibility" class="browser-default">
                                                                        <option value="public">🌍 Công khai</option>
                                                                        <option value="followers">👥 Bạn bè</option>
                                                                        <option value="private">🔒 Riêng tư</option>
                                                                    </select>
                                                    </div>
                                                </div>
                                                            <div class="col s12 m6">
                                                                <!-- Button để trigger chọn ảnh -->
                                                                <button type="button" id="select-images-btn" class="btn blue lighten-1 waves-effect waves-light">
                                                                    <i class="material-icons left">add_photo_alternate</i>
                                                                    Chọn ảnh
                                                                </button>
                                                                <!-- Input file ẩn đi -->
                                                                <input type="file" id="post-images" multiple accept="image/*" style="display: none;">
                                                                            </div>
                                                                        </div>

                                                        <!-- Nút hủy, đăng bài -->
                                                        <div class="row mb-0">
                                                            <div class="col s12 right-align">
                                                                <button id="clear-post-btn" class="btn-flat waves-effect waves-light" style="display: none;">
                                                                    <i class="material-icons left">clear</i>{{ __('body.cancel') }}
                                                                </button>
                                                                <button id="submit-post-btn" class="btn waves-effect waves-light gradient-45deg-purple-deep-orange">
                                                                    <i class="material-icons left">send</i>{{ __('body.post') }}
                                                                </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <!-- Bài viết sẽ được tải về đây -->
                                                <div id="posts-container">
                                                
                                                </div>
                                                
                                              
                                                <div class="center-align mt-5 mb-5">
                                                    <button id="load-more-btn" class="btn waves-effect waves-light" style="display: none;">
                                                        <i class="material-icons left">expand_more</i>Xem thêm
                                                    </button>
                                                </div>
                                            </div>
                                           <div class="tab-content" id="profile">
                                               <div>
                                                   <div class="row">
                                                       <div class="col l12 s12">
                                                           <!-- tabs content -->
                                                           <div id="general">
                                                                   <form id="frm_update_profile"  onsubmit="event.preventDefault(); return updateProfile();" method="post" enctype="multipart/form-data">
                                                                   @csrf
                                                                   <div class="row">
                                                                   
                                                                    <div class="image-upload-section">
                                                                       <div id="imagePreview" class="d-none">
                                                                            <h2>🖼️ Image Preview:</h2>
                                                                            <img id="previewImg" src="{{ auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar) }}" alt="Preview of the uploaded image">
                                                                       </div>
                                                                       <div class="media-body">
                                                                           <div class="general-action-btn">
                                                                                <button type="button" id="select-files" class="btn indigo" onclick="document.getElementById('upfile').click()">
                                                                                    <i class="material-icons left">cloud_upload</i>
                                                                                    <span>{{ __('body.upload_avatar') }}</span>
                                                                                </button>
                                                                                <button type="button" class="btn purple darken-2 modal-trigger" data-target="aiAvatarModal">
                                                                                    <i class="material-icons left">auto_awesome</i>
                                                                                    <span>{{ __('body.ai_avatar_generator') }}</span>
                                                                                </button>
                                                                                <button type="button" class="btn btn-light-pink" onclick="resetImage()">
                                                                                    <i class="material-icons left">refresh</i>
                                                                                    <span>{{ __('body.reset') }}</span>
                                                                               </button>
                                                                           </div>
                                                                            <small>📁 {{ __('body.allowed_formats') }}</small>
                                                                           <div class="upfilewrapper">
                                                                                <input id="upfile" name="avatar" type="file" accept="image/*" />
                                                                           </div>
                                                                       </div>
                                                                   
                                                                   </div>
                                                                       <div class="row">
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <label for="uname">{{ __('body.name_label') }}</label>
                                                                                   <input type="text" id="name" name="name" value="{{auth()->user()->name ?? ""}}" data-error=".errorTxt1">
                                                                                   <small class="errorTxt1"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <label for="name">{{ __('body.birthday_label') }}</label>
                                                                                   <input id="birthday" name="birthday" type="date" value="{{auth()->user()->birthday ?? ""}}" data-error=".errorTxt2">
                                                                                   <small class="errorTxt2"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <label for="email">{{ __('body.email_label') }}</label>
                                                                                   <input id="email" type="email" disabled name="email" value="{{auth()->user()->email ?? ""}}" data-error=".errorTxt3">
                                                                                   <small class="errorTxt3"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <input id="phone" type="number" name="phone" value="{{auth()->user()->phone ?? ""}}">
                                                                                   <label for="company">{{ __('body.phone_label') }}</label>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                   <input id="user_id" type="text" name="user_id"  value="{{auth()->user()->user_id ?? ""}}">
                                                                                   <label for="user_id">{{ __('body.id_label') }}</label>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <select id="province" name="province">
                                                                                       <option value="" disabled selected>{{ __('body.select_province') }}</option>
                                                                                   </select>
                                                                                   <label>{{ __('body.province_label') }}</label>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <select id="district" name="district">
                                                                                       <option value="" disabled selected>{{ __('body.select_district') }}</option>
                                                                                      </select>
                                                                                   <label>{{ __('body.district_label') }}</label>
                                                                                 </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <select id="ward" name="ward">
                                                                                       <option value="" disabled selected>{{ __('body.select_ward') }}</option>
                                                                                      </select>
                                                                                   <label>{{ __('body.ward_label') }}</label>
                                                                                 </div>
                                                                           </div>
                                                                           <div class="col s6">
                                                                               <div class="input-field">
                                                                                   <input id="address" name="address" type="text" value="{{auth()->user()->address ?? ""}}">
                                                                                   <label for="address">{{ __('body.address_label') }}</label>
                                                                                 </div>
                                                                           </div>
                                                                           <div class="col s12 display-flex justify-content-end form-action">
                                                                               <button type="submit" class="btn indigo waves-effect waves-light mr-2">
                                                                                  {{ __('body.save_changes') }}
                                                                               </button>
                                                                           </div>
                                                                       </div>
                                                                   </form>
                                                               </div>
                                                           </div>
                                                           <div id="change-password">
                                                               <div class="card-panel">
                                                                  <form id="frm_change_password" onsubmit="event.preventDefault(); return changePassword();">
                                                                      @csrf
                                                                       <div class="row">
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                  <input id="oldpswd" name="oldpswd" type="password" required data-error=".errorTxt4">
                                                                                  <label for="oldpswd">{{ __('body.old_password') }}</label>
                                                                                  <small class="errorTxt4 red-text"></small>
                                                                               </div>
                                                                              <small>{{ __('body.password_google') }}</small>
                                                                           </div>
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                  <input id="newpswd"  name="newpswd" type="password" required minlength="6" data-error=".errorTxt5">
                                                                                  <label for="newpswd">{{ __('body.new_password') }}</label>
                                                                                  <small class="errorTxt5 red-text"></small>
                                                                               </div>
                                                                           </div>
                                                                           <div class="col s12">
                                                                               <div class="input-field">
                                                                                  <input id="repswd" onpaste="return false" type="password" name="repswd" required data-error=".errorTxt6">
                                                                                  <label for="repswd">{{ __('body.confirm_new_password') }}</label>
                                                                                  <small class="errorTxt6 red-text"></small>
                                                                               </div>
                                                                              
                                                                           </div>
                                                                         
                                                                           <div class="col s12 display-flex justify-content-end form-action">
                                                                              <button type="submit" class="btn indigo waves-effect waves-light mr-1">
                                                                                  <i class="material-icons left">lock</i>
                                                                                  {{ __('body.change_password') }}
                                                                              </button>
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
                                        <h6>{{ __('body.who_to_follow') }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col s2 mt-2 pr-0 circle">
                                        <a href="#"><img class="responsive-img circle"
                                                         src="{{asset('template/body/images/user/2.jpg')}}" alt=""></a>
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
                                                         src="{{asset('template/body/images/user/7.jpg')}}" alt=""></a>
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
                                                         src="{{asset('template/body/images/user/4.jpg')}}" alt=""></a>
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
                                                         src="{{asset('template/body/images/user/8.jpg')}}" alt=""></a>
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
                                        <h6>{{ __('body.latest_updates') }}</h6>
                                        <p class="latest-update">{{ __('body.make_metronic') }}<span class="right"> <a href="#">+480</a> </span>
                                        </p>
                                        <p class="latest-update">{{ __('body.programming_language') }} <span class="right"> <a href="#">+12</a> </span>
                                        </p>
                                        <p class="latest-update">{{ __('body.project_completed') }} <span class="right"> <a
                                                    href="#">+570</a> </span></p>
                                        <p class="latest-update">{{ __('body.new_customer') }} <span class="right"><a href="#">+120</a> </span>
                                        </p>
                                        <p class="latest-update">{{ __('body.annual_companies') }}<span class="right"> <a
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

    <!-- AI Avatar Generator Modal -->
    <div id="aiAvatarModal" class="modal modal-fixed-footer ai-avatar-modal">
        <div class="modal-content">
            <h4 class="ai-avatar-header">
                <i class="material-icons left">auto_awesome</i>
                {{ __('body.ai_avatar_title') }}
            </h4>
            <p class="ai-avatar-desc">{{ __('body.ai_avatar_description') }}</p>

            <!-- Tab Navigation -->
            <ul class="tabs ai-avatar-tabs">
                <li class="tab"><a class="active" href="#generate-tab">
                    <i class="material-icons tiny">create</i> {{ __('body.ai_avatar_generate') }}
                </a></li>
                <li class="tab"><a href="#history-tab">
                    <i class="material-icons tiny">history</i> {{ __('body.ai_avatar_history') }}
                </a></li>
            </ul>

            <!-- Generate Tab -->
            <div id="generate-tab" class="ai-avatar-tab-content">
                <div class="row">
                    <div class="col s12">
                        <div class="input-field">
                            <i class="material-icons prefix">edit</i>
                            <textarea id="ai-prompt" class="materialize-textarea" placeholder="{{ __('body.ai_avatar_prompt_placeholder') }}"></textarea>
                            <label for="ai-prompt">{{ __('body.ai_avatar_prompt') }}</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col s12">
                        <label>{{ __('body.ai_avatar_style') }}</label>
                        <div class="ai-style-grid" id="styleGrid">
                            <!-- Styles will be loaded via JavaScript -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col s12 center-align">
                        <button class="btn waves-effect waves-light purple darken-2 btn-large" id="generateAvatarBtn">
                            <i class="material-icons left">auto_awesome</i>
                            {{ __('body.ai_avatar_generate') }}
                        </button>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loadingState" class="ai-loading" style="display: none;">
                    <div class="preloader-wrapper big active">
                        <div class="spinner-layer spinner-purple-only">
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
                    <p>{{ __('body.ai_avatar_generating') }}</p>
                    <p class="grey-text">{{ __('body.ai_avatar_generating_time') }}</p>
                </div>

                <!-- Generated Result -->
                <div id="generatedResult" class="ai-result" style="display: none;">
                    <div class="card">
                        <div class="card-image">
                            <img id="generatedImage" src="" alt="Generated Avatar">
                        </div>
                        <div class="card-content center-align">
                            <p class="grey-text" id="generationInfo"></p>
                        </div>
                        <div class="card-action center-align">
                            <button class="btn waves-effect waves-light green" id="setAsAvatarBtn">
                                <i class="material-icons left">check_circle</i>
                                {{ __('body.ai_avatar_set_as_avatar') }}
                            </button>
                            <button class="btn waves-effect waves-light blue" id="downloadAvatarBtn">
                                <i class="material-icons left">download</i>
                                {{ __('body.ai_avatar_download') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Tab -->
            <div id="history-tab" class="ai-avatar-tab-content">
                <div id="avatarHistory" class="ai-history-grid">
                    <!-- History will be loaded via JavaScript -->
                </div>
                <div id="noHistory" style="display: none;" class="center-align grey-text">
                    <i class="material-icons large">image_not_supported</i>
                    <p>{{ __('body.ai_avatar_no_history') }}</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-light btn-flat">{{ __('body.ai_avatar_close') }}</a>
        </div>
    </div>

<!-- Image Gallery Modal -->
<div id="imageGalleryModal" class="modal modal-fixed-footer">
    <div class="modal-content">
        
        <!-- Main Image Display -->
        <div class="center-align">
            <img id="modalMainImage" src="" alt="Post Image" class="responsive-img show">
        </div>
        
        <!-- Navigation Arrows -->
        <div class="fixed-action-btn horizontal" style="top: 50%; left: 20px; transform: translateY(-50%);">
            <button class="btn-floating btn-large waves-effect waves-light" id="prevImageBtn">
                <i class="material-icons">chevron_left</i>
            </button>
        </div>
        <div class="fixed-action-btn horizontal" style="top: 50%; right: 20px; transform: translateY(-50%);">
            <button class="btn-floating btn-large waves-effect waves-light" id="nextImageBtn">
                <i class="material-icons">chevron_right</i>
            </button>
        </div>
        
        <!-- Image Counter -->
        <div class="center-align" style="margin-top: 20px;">
            <span class="badge" id="imageCounter">1 / 1</span>
        </div>
        
        <!-- Thumbnail Strip -->
        <div class="row" style="margin-top: 20px;">
            <div class="col s12">
                <div id="thumbnailStrip" style="display: flex; gap: 10px; overflow-x: auto; max-height: 100px;">
                    <!-- Thumbnails will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="modal-close waves-effect waves-green btn-flat">Đóng</button>
    </div>
</div>

@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('css/user-profile-page.css') }}">
@endpush

@push('js')
    <script src="{{url('js/body/profile.js')}}"></script>
    <script src="{{url('js/body/ai-avatar.js')}}"></script>
    <script src="{{ mix('js/app.js') }}"></script>

    <script>
        // User data
        var currentUserId = {{ auth()->id() }};
        
        // Location data
        var district_db = "{{ auth()->user()->district ?? '' }}";
        var province_db = "{{ auth()->user()->province ?? '' }}";
        var ward_db = "{{ auth()->user()->ward ?? '' }}";
    </script>

@endpush
