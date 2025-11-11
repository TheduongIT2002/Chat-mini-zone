/**
 * Newsfeed JavaScript
 * Handles post creation, loading, and interactions
 */

$(document).ready(function() {
    // Initialize Materialize components
    $('.modal').modal();
    
    let currentPage = 1;
    let isLoading = false;
    let hasMorePosts = true;

    // Initialize
    initializeNewsfeed();
    
    /**
     * Initialize newsfeed functionality
     */
    function initializeNewsfeed() {
        // Load initial posts
        loadPosts(1, false);
        
        // Initialize form handlers
        initializePostForm();
        initializeImagePreview();
        
        // Initialize load more
        initializeLoadMore();
        
        // Initialize Materialize components
        M.textareaAutoResize($('#post-content'));
        $('select').formSelect();
    }
    
    /**
     * Initialize post creation form
     */
    function initializePostForm() {
        $('#create-post-form').on('submit', function(e) {
            e.preventDefault();
            createPost();
        });
    }
    
    /**
     * Initialize image preview functionality
     */
    function initializeImagePreview() {
        $('#post-images').on('change', function() {
            const files = this.files;
            const previewContainer = $('#media-preview-container');
            
            if (files.length > 0) {
                previewContainer.empty().show();
                
                for (let i = 0; i < files.length && i < 10; i++) {
                    const file = files[i];
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const previewItem = $(`
                            <div class="media-preview-item">
                                <img src="${e.target.result}" alt="Preview">
                                <button type="button" class="btn-small red remove-image" data-index="${i}">
                                    <i class="material-icons">close</i>
                                </button>
                            </div>
                        `);
                        previewContainer.append(previewItem);
                    };
                    
                    reader.readAsDataURL(file);
                }
            } else {
                previewContainer.hide();
            }
        });
        
        // Remove image preview
        $(document).on('click', '.remove-image', function() {
            const index = $(this).data('index');
            $(this).parent().remove();
            
            // Reset file input if no images left
            if ($('.media-preview-item').length === 0) {
                $('#media-preview-container').hide();
                $('#post-images').val('');
            }
        });
    }
    
    /**
     * Initialize load more functionality
     */
    function initializeLoadMore() {
        $('#load-more-btn').on('click', function() {
            if (!isLoading && hasMorePosts) {
                loadPosts(currentPage + 1, true);
            }
        });
    }
    
    /**
     * Create new post
     */
    function createPost() {
        const form = $('#create-post-form')[0];
        const formData = new FormData(form);
        
        // Disable submit button
        const submitBtn = $('#create-post-form button[type="submit"]');
        submitBtn.prop('disabled', true).html('<i class="material-icons left">hourglass_empty</i>Đang đăng...');
        
        $.ajax({
            url: '/posts',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status === 201) {
                    // Show success message
                    M.toast({html: '✅ Đăng bài thành công!', classes: 'green'});
                    
                    // Reset form
                    form.reset();
                    $('#media-preview-container').hide();
                    M.textareaAutoResize($('#post-content'));
                    
                    // Reload posts
                    loadPosts(1, false);
                } else {
                    M.toast({html: '❌ ' + response.message, classes: 'red'});
                }
            },
            error: function(xhr) {
                let message = 'Có lỗi xảy ra khi đăng bài';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                M.toast({html: '❌ ' + message, classes: 'red'});
            },
            complete: function() {
                // Re-enable submit button
                submitBtn.prop('disabled', false).html('<i class="material-icons left">send</i>Đăng');
            }
        });
    }
    
    /**
     * Load posts from server
     */
    function loadPosts(page = 1, append = false) {
        if (isLoading) return;
        
        isLoading = true;
        
        // Show loading indicator
        if (!append) {
            $('#posts-container').html(`
                <div class="center-align py-5">
                    <div class="preloader-wrapper active">
                        <div class="spinner-layer spinner-blue-only">
                            <div class="circle-clipper left"><div class="circle"></div></div>
                            <div class="gap-patch"><div class="circle"></div></div>
                            <div class="circle-clipper right"><div class="circle"></div></div>
                        </div>
                    </div>
                    <p class="mt-3">Đang tải bài viết...</p>
                </div>
            `);
        }
        
        $.ajax({
            url: '/posts/newsfeed',
            type: 'GET',
            data: {
                page: page,
                per_page: 10
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.status === 200) {
                    renderPosts(response.data, append);
                    currentPage = page;
                    
                    // Check if there are more posts
                    hasMorePosts = response.data.current_page < response.data.last_page;
                    
                    // Show/hide load more button
                    if (hasMorePosts) {
                        $('#load-more-container').show();
                    } else {
                        $('#load-more-container').hide();
                    }
                } else {
                    M.toast({html: '❌ ' + response.message, classes: 'red'});
                }
            },
            error: function(xhr) {
                M.toast({html: '❌ Không thể tải bài viết', classes: 'red'});
                
                if (!append) {
                    $('#posts-container').html(`
                        <div class="center-align py-5">
                            <i class="material-icons large grey-text">error_outline</i>
                            <p class="mt-3 grey-text">Không thể tải bài viết</p>
                            <button class="btn waves-effect waves-light" onclick="location.reload()">
                                <i class="material-icons left">refresh</i>Thử lại
                            </button>
                        </div>
                    `);
                }
            },
            complete: function() {
                isLoading = false;
            }
        });
    }
    
    /**
     * Render posts to HTML
     */
    function renderPosts(data, append = false) {
        const postsContainer = $('#posts-container');
        
        if (!append) {
            postsContainer.empty();
        }
        
        if (data.data.length === 0 && !append) {
            postsContainer.html(`
                <div class="center-align py-5">
                    <i class="material-icons large grey-text">post_add</i>
                    <p class="mt-3 grey-text">Chưa có bài viết nào</p>
                </div>
            `);
            return;
        }
        
        data.data.forEach(function(post) {
            const postHtml = renderSinglePost(post);
            postsContainer.append(postHtml);
        });
        
        // Initialize Materialize components for new posts
        $('.materialboxed').materialbox();
        
        // Initialize post interactions
        initializePostInteractions();
    }
    
    /**
     * Render single post HTML
     */
    function renderSinglePost(post) {
        const userAvatar = post.user.avatar === 'uploads/image/avatar_default.png' 
            ? '/' + post.user.avatar 
            : '/storage/' + post.user.avatar;
        
        // Privacy status display
        let privacyIcon = '';
        let privacyText = '';
        switch(post.visibility) {
            case 'private':
                privacyIcon = 'lock';
                privacyText = 'Riêng tư';
                break;
            case 'followers':
                privacyIcon = 'people';
                privacyText = 'Bạn bè';
                break;
            case 'public':
            default:
                privacyIcon = 'public';
                privacyText = 'Cộng đồng';
                break;
        }
        
        // Improved image layout
        let postImages = '';
        if (post.images && post.images.length > 0) {
            const imageCount = post.images.length;
            
            if (imageCount === 1) {
                // 1 ảnh - hiển thị full width
                postImages = `
                    <div class="post-images-container single-image">
                        <img src="/${post.images[0].path}" alt="Post image" class="responsive-img materialboxed post-image">
                    </div>
                `;
            } else if (imageCount === 2) {
                // 2 ảnh - song song
                postImages = `
                    <div class="post-images-container two-images">
                        <div class="image-grid">
                            <img src="/${post.images[0].path}" alt="Post image" class="responsive-img materialboxed post-image">
                            <img src="/${post.images[1].path}" alt="Post image" class="responsive-img materialboxed post-image">
                        </div>
                    </div>
                `;
            } else if (imageCount === 3) {
                // 3 ảnh - 2 trên, 1 dưới
                postImages = `
                    <div class="post-images-container three-images">
                        <div class="image-grid">
                            <div class="top-row">
                                <img src="/${post.images[0].path}" alt="Post image" class="responsive-img materialboxed post-image">
                                <img src="/${post.images[1].path}" alt="Post image" class="responsive-img materialboxed post-image">
                            </div>
                            <div class="bottom-row">
                                <img src="/${post.images[2].path}" alt="Post image" class="responsive-img materialboxed post-image">
                            </div>
                        </div>
                    </div>
                `;
            } else if (imageCount === 4) {
                // 4 ảnh - 2x2 grid
                postImages = `
                    <div class="post-images-container four-images">
                        <div class="image-grid">
                            <div class="top-row">
                                <img src="/${post.images[0].path}" alt="Post image" class="responsive-img materialboxed post-image">
                                <img src="/${post.images[1].path}" alt="Post image" class="responsive-img materialboxed post-image">
                            </div>
                            <div class="bottom-row">
                                <img src="/${post.images[2].path}" alt="Post image" class="responsive-img materialboxed post-image">
                                <img src="/${post.images[3].path}" alt="Post image" class="responsive-img materialboxed post-image">
                            </div>
                        </div>
                    </div>
                `;
            } else {
                // >4 ảnh - hiển thị 3 ảnh đầu + overlay số còn lại trên ảnh thứ 4
                const remainingCount = imageCount - 3;
                postImages = `
                    <div class="post-images-container many-images">
                        <div class="image-grid">
                            <div class="top-row">
                                <img src="/${post.images[0].path}" alt="Post image" class="responsive-img materialboxed post-image">
                                <img src="/${post.images[1].path}" alt="Post image" class="responsive-img materialboxed post-image">
                            </div>
                            <div class="bottom-row">
                                <img src="/${post.images[2].path}" alt="Post image" class="responsive-img materialboxed post-image">
                                <div class="more-images-overlay" data-post-id="${post.id}">
                                    <img src="/${post.images[3].path}" alt="Post image" class="responsive-img post-image">
                                    <div class="overlay-text image-overlay">
                                        <span class="more-count">+${remainingCount}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        }
        
        const isLiked = post.is_liked_by_user;
        const likeIcon = isLiked ? 'favorite' : 'favorite_border';
        const likeColor = isLiked ? 'red-text' : '';
        
        return `
            <div class="card post-card mt-4" data-post-id="${post.id}">
                <div class="card-content">
                    <div class="post-header">
                        <div class="row mb-0">
                            <div class="col s1">
                                <img class="responsive-img circle" src="${userAvatar}" alt="${post.user.name}" style="width: 40px; height: 40px;">
                            </div>
                            <div class="col s11">
                                <div class="user-info">
                                    <p class="m-0 user-name">
                                        <strong>${post.user.name}</strong>
                                        <span class="grey-text time-ago">
                                            <i class="material-icons tiny">access_time</i>
                                            ${post.time_ago}
                                        </span>
                                    </p>
                                    <div class="privacy-status">
                                        <i class="material-icons tiny grey-text">${privacyIcon}</i>
                                        <span class="grey-text small">${privacyText}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="post-content mt-3">
                        <p>${post.content}</p>
                    </div>
                </div>
                
                ${postImages}
                
                <div class="card-action">
                    <div class="post-actions">
                        <a href="#" class="btn-flat like-btn ${likeColor}" data-post-id="${post.id}">
                            <i class="material-icons left">${likeIcon}</i>
                            <span class="like-count">${post.like_count || 0}</span>
                        </a>
                        <a href="#" class="btn-flat comment-btn" data-post-id="${post.id}">
                            <i class="material-icons left">chat_bubble_outline</i>
                            <span class="comment-count">${post.comments_count || 0}</span>
                        </a>
                        <a href="#" class="btn-flat share-btn" data-post-id="${post.id}">
                            <i class="material-icons left">share</i>
                            <span class="share-count">${post.shares_count || 0}</span>
                        </a>
                    </div>
                </div>
            </div>
        `;
    }
    
    /**
     * Initialize post interactions (like, comment, share)
     */
    function initializePostInteractions() {
        // Like button
        $('.like-btn').off('click').on('click', function(e) {
            e.preventDefault();
            const postId = $(this).data('post-id');
            toggleLike(postId, $(this));
        });
        
        // Comment button
        $('.comment-btn').off('click').on('click', function(e) {
            e.preventDefault();
            const postId = $(this).data('post-id');
            // TODO: Implement comment functionality
            M.toast({html: 'Tính năng bình luận sẽ sớm có!', classes: 'blue'});
        });
        
        // Share button
        $('.share-btn').off('click').on('click', function(e) {
            e.preventDefault();
            const postId = $(this).data('post-id');
            // TODO: Implement share functionality
            M.toast({html: 'Tính năng chia sẻ sẽ sớm có!', classes: 'blue'});
        });
        
        // More images overlay
        $('.more-images-overlay').off('click').on('click', function() {
            const postId = $(this).data('post-id');
            openImageGallery(postId, 0); // Open from first image
        });
        
        // Individual image click handled by global event listener
    }
    
    /**
     * Toggle like on post
     */
    function toggleLike(postId, button) {
        $.ajax({
            url: `/posts/${postId}/like`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status === 200) {
                    const isLiked = response.data.is_liked;
                    const likeCount = response.data.like_count;
                    
                    // Update button appearance
                    const icon = button.find('i');
                    const countSpan = button.find('.like-count');
                    
                    if (isLiked) {
                        button.addClass('red-text');
                        icon.text('favorite');
                    } else {
                        button.removeClass('red-text');
                        icon.text('favorite_border');
                    }
                    
                    countSpan.text(likeCount);
                } else {
                    M.toast({html: '❌ ' + response.message, classes: 'red'});
                }
            },
            error: function() {
                M.toast({html: '❌ Không thể thích bài viết', classes: 'red'});
            }
        });
    }
    
    
    /**
     * Image Gallery Modal functionality
     */
    let currentImages = [];
    let currentImageIndex = 0;
    
    // Handle click on image overlay (show more images)
    $(document).on('click', '.more-images-overlay', function(e) {
        console.log('More images overlay clicked!');
        e.preventDefault();
        e.stopPropagation();
        
        const postElement = $(this).closest('.post-card');
        const postId = postElement.data('post-id');
        console.log('Post ID:', postId);
        
        // Get all images from this post
        const imageElements = postElement.find('.post-image');
        currentImages = [];
        
        imageElements.each(function() {
            currentImages.push($(this).attr('src'));
        });
        
        if (currentImages.length > 0) {
            openImageGallery(postId, 0);
        }
    });
    
    // Handle click on individual images to open gallery
    $(document).on('click', '.post-image', function(e) {
        console.log('Individual image clicked!');
        e.preventDefault();
        e.stopPropagation();
        
        const postCard = $(this).closest('.post-card');
        const postId = postCard.data('post-id');
        console.log('Post ID:', postId);
        
        // Find the index of clicked image
        const clickedSrc = $(this).attr('src');
        const allImages = postCard.find('.post-image');
        let imageIndex = 0;
        
        allImages.each(function(index) {
            if ($(this).attr('src') === clickedSrc) {
                imageIndex = index;
                return false; // break loop
            }
        });
        
        openImageGallery(postId, imageIndex);
    });
    
    function openImageGallery(postId, startIndex = 0) {
        console.log('openImageGallery called with postId:', postId, 'startIndex:', startIndex);
        // Find the post data
        const postCard = $(`.post-card[data-post-id="${postId}"]`);
        console.log('Found post card:', postCard.length);
        if (!postCard.length) return;
        
        // Get all images from this post
        const images = postCard.find('.post-image');
        currentImages = [];
        
        images.each(function() {
            const src = $(this).attr('src');
            if (src) {
                currentImages.push(src);
            }
        });
        
        if (currentImages.length === 0) return;
        
        currentImageIndex = Math.max(0, Math.min(startIndex, currentImages.length - 1));
        
        updateModalImage();
        updateThumbnails();
        updateNavigationButtons();
        
        // Show modal using Materialize
        console.log('Showing modal with', currentImages.length, 'images');
        const modalElement = $('#imageGalleryModal');
        console.log('Modal element found:', modalElement.length > 0);
        
        if (modalElement.length > 0) {
            // Initialize Materialize modal if not already initialized
            if (!modalElement.hasClass('modal-initialized')) {
                modalElement.modal({
                    dismissible: true,
                    opacity: 0.5,
                    inDuration: 300,
                    outDuration: 200,
                    startingTop: '4%',
                    endingTop: '10%'
                });
                modalElement.addClass('modal-initialized');
            }
            modalElement.modal('open');
        } else {
            console.error('Modal element not found!');
        }
    }
    
    function updateModalImage() {
        const mainImage = document.getElementById('modalMainImage');
        const imageCounter = document.getElementById('imageCounter');
        
        // Add loading class
        mainImage.classList.add('image-transition');
        
        setTimeout(() => {
            mainImage.src = currentImages[currentImageIndex];
            imageCounter.textContent = `${currentImageIndex + 1} / ${currentImages.length}`;
            
            // Remove loading class after image loads
            mainImage.onload = function() {
                mainImage.classList.remove('image-transition');
                mainImage.classList.add('show');
            };
        }, 150);
    }
    
    function updateThumbnails() {
        const thumbnailStrip = document.getElementById('thumbnailStrip');
        thumbnailStrip.innerHTML = '';
        
        currentImages.forEach((imageSrc, index) => {
            const thumbnailDiv = document.createElement('div');
            thumbnailDiv.className = `thumbnail-item ${index === currentImageIndex ? 'active' : ''}`;
            thumbnailDiv.innerHTML = `<img src="${imageSrc}" alt="Thumbnail ${index + 1}">`;
            
            thumbnailDiv.addEventListener('click', () => {
                currentImageIndex = index;
                updateModalImage();
                updateThumbnails();
                updateNavigationButtons();
            });
            
            thumbnailStrip.appendChild(thumbnailDiv);
        });
    }
    
    function updateNavigationButtons() {
        const prevBtn = document.getElementById('prevImageBtn');
        const nextBtn = document.getElementById('nextImageBtn');
        
        prevBtn.disabled = currentImageIndex === 0;
        nextBtn.disabled = currentImageIndex === currentImages.length - 1;
    }
    
    // Navigation button handlers
    document.getElementById('prevImageBtn').addEventListener('click', () => {
        if (currentImageIndex > 0) {
            currentImageIndex--;
            updateModalImage();
            updateThumbnails();
            updateNavigationButtons();
        }
    });
    
    document.getElementById('nextImageBtn').addEventListener('click', () => {
        if (currentImageIndex < currentImages.length - 1) {
            currentImageIndex++;
            updateModalImage();
            updateThumbnails();
            updateNavigationButtons();
        }
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('imageGalleryModal');
        if (modal.classList.contains('show')) {
            if (e.key === 'ArrowLeft' && currentImageIndex > 0) {
                currentImageIndex--;
                updateModalImage();
                updateThumbnails();
                updateNavigationButtons();
            } else if (e.key === 'ArrowRight' && currentImageIndex < currentImages.length - 1) {
                currentImageIndex++;
                updateModalImage();
                updateThumbnails();
                updateNavigationButtons();
            }
        }
    });
});
