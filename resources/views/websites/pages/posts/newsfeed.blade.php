@extends('templates.pages.master')

@section('content')
<div id="main">
    <div class="row">
        <div class="content-wrapper-before gradient-45deg-indigo-purple"></div>
        <div class="breadcrumbs-dark pb-0 pt-4" id="breadcrumbs-wrapper">
            <!-- Search for small screen-->
            <div class="container">
                <div class="row">
                    <div class="col s10 m6 l6">
                        <h5 class="breadcrumbs-title mt-0 mb-0"><span>{{ __('body.newsfeed') }}</span></h5>
                        <ol class="breadcrumbs mb-0">
                            <li class="breadcrumb-item"><a href="{{route('users.profile')}}">{{ __('body.home') }}</a></li>
                            <li class="breadcrumb-item active">{{ __('body.newsfeed') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col s12">
            <div class="container">
                <div class="section newsfeed-page">
                    <div class="row">
                        <!-- Left Sidebar -->
                        <div class="col s12 m3 l3">
                            <div class="card">
                                <div class="card-content">
                                    <div class="center-align">
                                        <img src="{{ auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar) }}" 
                                             alt="avatar" class="circle responsive-img" style="width: 80px; height: 80px;">
                                        <h6 class="mt-2">{{ auth()->user()->name }}</h6>
                                        <p class="grey-text">{{ auth()->user()->user_id }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="card">
                                <div class="card-content">
                                    <h6>{{ __('body.quick_actions') }}</h6>
                                    <div class="collection">
                                        <a href="{{ route('users.profile') }}" class="collection-item">
                                            <i class="material-icons left">person</i>{{ __('body.my_profile') }}
                                        </a>
                                        <a href="{{ route('users.chat') }}" class="collection-item">
                                            <i class="material-icons left">chat</i>{{ __('body.messages') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Main Content -->
                        <div class="col s12 m6 l6">
                            <!-- Post Composer -->
                            <div class="card post-composer">
                                <div class="card-content">
                                    <form id="create-post-form" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row mb-0">
                                            <div class="col s1">
                                                <img src="{{ auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar) }}" 
                                                     alt="avatar" class="circle responsive-img" style="width: 40px; height: 40px;">
                                            </div>
                                            <div class="col s11">
                                                <div class="input-field">
                                                    <textarea id="post-content" name="content" class="materialize-textarea" 
                                                              placeholder="Bạn đang nghĩ gì?" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Media Preview Container -->
                                        <div id="media-preview-container" class="media-preview-container" style="display: none;">
                                        </div>
                                        
                                        <div class="row mb-0">
                                            <div class="col s12">
                                                <div class="post-actions">
                                                    <input type="file" id="post-images" name="images[]" multiple accept="image/*" style="display: none;">
                                                    <input type="hidden" name="visibility" value="public">
                                                    
                                                    <a href="#" class="btn-flat" onclick="document.getElementById('post-images').click()">
                                                        <i class="material-icons left">photo</i>Ảnh
                                                    </a>
                                                    
                                                    <select name="visibility" class="browser-default right" style="width: 120px;">
                                                        <option value="public">🌍 Cộng đồng</option>
                                                        <option value="followers">👥 Bạn bè</option>
                                                        <option value="private">🔒 Riêng tư</option>
                                                    </select>
                                                    
                                                    <button type="submit" class="btn waves-effect waves-light right mr-2">
                                                        <i class="material-icons left">send</i>Đăng
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Posts Container -->
                            <div id="posts-container">
                                <!-- Posts will be loaded here via AJAX -->
                                <div class="center-align py-5">
                                    <div class="preloader-wrapper active">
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
                                    <p class="mt-3">Đang tải bài viết...</p>
                                </div>
                            </div>
                            
                            <!-- Load More Button -->
                            <div class="center-align mt-4" id="load-more-container" style="display: none;">
                                <button id="load-more-btn" class="btn waves-effect waves-light">
                                    <i class="material-icons left">expand_more</i>Xem thêm
                                </button>
                            </div>
                        </div>
                        
                        <!-- Right Sidebar -->
                        <div class="col s12 m3 l3">
                            <!-- Online Friends -->
                            <div class="card">
                                <div class="card-content">
                                    <h6>{{ __('body.online_friends') }}</h6>
                                    <div class="collection">
                                        <div class="collection-item center-align grey-text">
                                            <i class="material-icons">people_outline</i>
                                            <p>Chưa có bạn bè trực tuyến</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Trending -->
                            <div class="card">
                                <div class="card-content">
                                    <h6>{{ __('body.trending') }}</h6>
                                    <div class="collection">
                                        <div class="collection-item center-align grey-text">
                                            <i class="material-icons">trending_up</i>
                                            <p>Chưa có xu hướng</p>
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
</div>

<!-- Image Gallery Modal -->
<div id="imageGalleryModal" class="modal modal-fixed-footer">
    <div class="modal-content">
        <h4 class="center-align">{{ __('body.photos') }}</h4>
        
        <!-- Main Image Display -->
        <div class="center-align">
            <img id="modalMainImage" src="" alt="Post Image" class="responsive-img" style="max-height: 70vh; object-fit: contain;">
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

@push('js')
<script src="{{ asset('js/body/newsfeed.js') }}"></script>
@endpush
