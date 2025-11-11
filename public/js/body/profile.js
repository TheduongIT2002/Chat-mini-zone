function updateProfile() {
    var frm = $("#frm_update_profile");
    var formData = new FormData(frm[0]);

    // Thêm CSRF token
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'))
    $.ajax({
        type: "POST",
        url: "/users/update/profile",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(response) {
           
            if (response.status == 200) {
                showNotification('✅ ' + response.message, 'success');
                if (response.data) {
                     console.log(response.data);
                     $("#name").val(response.data.name);
                     $("#email").val(response.data.email);
                     $("#phone").val(response.data.phone);
                     $("#address").val(response.data.address);
                     $("#user_id").val(response.data.user_id);
                     
                     // Cập nhật biến global để reload địa chỉ đúng
                     if (response.data.province) province_db = response.data.province;
                     if (response.data.district) district_db = response.data.district;
                     if (response.data.ward) ward_db = response.data.ward;
                     
                     // Reload lại địa chỉ nếu có thay đổi
                     if (response.data.province) {
                         reloadAddressAfterUpdate();
                     }
                     
                     $('.user-avatar').attr('src', response.data.avatar);
                }
                
            
            } else {
                showNotification('❌ ' + response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            showNotification('❌ Có lỗi xảy ra khi cập nhật profile', 'error');
        }
    })
}

function changePassword() {
    // Clear previous errors
    $('.errorTxt4, .errorTxt5, .errorTxt6').text('');
    
    var frm = $("#frm_change_password");
    var formData = new FormData(frm[0]);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    
    // Disable submit button
    var submitBtn = $('#frm_change_password button[type="submit"]');
    submitBtn.prop('disabled', true).html('<i class="material-icons left">hourglass_empty</i>Đang xử lý...');
    
    $.ajax({
        type: "POST",
        url: "/users/change/password",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(response) {
            if (response.status == 200) {
                showNotification('✅ ' + response.message, 'success');
                
                // Reset form
                $('#frm_change_password')[0].reset();
                M.updateTextFields();
            } else {
                showNotification('❌ ' + response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', xhr.responseJSON);
            
            // Kiểm tra xem có response JSON không
            if (xhr.responseJSON) {
                var response = xhr.responseJSON;
                
                // Hiển thị message chính (nếu có)
                if (response.message) {
                    showNotification('❌ ' + response.message, 'error');
                }
                
                // Hiển thị lỗi validation vào các field tương ứng
                if (response.errors) {
                    // Lỗi mật khẩu cũ
                    if (response.errors.oldpswd) {
                        $('.errorTxt4').text(response.errors.oldpswd[0]);
                    }
                    // Lỗi mật khẩu mới
                    if (response.errors.newpswd) {
                        $('.errorTxt5').text(response.errors.newpswd[0]);
                    }
                    // Lỗi nhập lại mật khẩu
                    if (response.errors.repswd) {
                        $('.errorTxt6').text(response.errors.repswd[0]);
                    }
                }
            } else {
                showNotification('❌ Có lỗi xảy ra khi đổi mật khẩu', 'error');
            }
        },
        complete: function() {
            // Re-enable submit button
            submitBtn.prop('disabled', false).html('<i class="material-icons left">lock</i>Đổi mật khẩu');
        }
    });
    
    return false;
}

// xử lý call api quận huyện phường xã
$(document).ready(function () {
    // Khởi tạo Materialize select
    $('select').formSelect();
    
    // Initialize Materialize components - exclude imageGalleryModal (will init separately)
    $('.modal:not(#imageGalleryModal)').modal();
    
    // Debug: Check if button exists
    console.log('Select images button found:', $('#select-images-btn').length > 0);
    console.log('File input found:', $('#post-images').length > 0);

   
    axios.get("/api/get-provinces")
        .then(function(response) {
            var provinceSelect = $("#province");
            provinceSelect.empty();
            provinceSelect.append("<option value='' disabled selected>Chọn tỉnh/thành</option>");
            
            $.each(response.data, function(i, province) {
                var isSelected = province.name === province_db ? 'selected' : '';
                provinceSelect.append("<option data-id='"+ province.code + "' value='" + province.name + "' " + isSelected + ">" + province.name + "</option>");
            });
            
            // Cập nhật Materialize select
            provinceSelect.formSelect();
            
            // Nếu có giá trị mặc định, load quận huyện
            if (province_db && province_db !== '') {
                loadDistricts();
            }
        })
        .catch(function(error) {
            console.error('Error loading provinces:', error);
            showNotification('❌ Không thể tải danh sách tỉnh thành. Vui lòng thử lại!', 'error');
        });

    // Xử lý khi thay đổi tỉnh
    $("#province").change(function() {
        loadDistricts();
    });

    // Xử lý khi thay đổi quận huyện
    $("#district").change(function() {
        loadWards();
    });

    // Hàm load quận huyện
    function loadDistricts() {
        var provinceId = $("#province").find(":selected").data("id");
        
        if (!provinceId) return;
        
        // Reset danh sách quận/huyện và phường/xã
        $("#district").empty().append("<option value='' disabled selected>Chọn quận/huyện</option>");
        $("#ward").empty().append("<option value='' disabled selected>Chọn phường/xã</option>");
        
        $("#district").formSelect();
        $("#ward").formSelect();

        // Gọi API lấy quận huyện
        axios.get("/api/get-province/" + provinceId)
            .then(function(response) {
                var districtSelect = $("#district");
                $.each(response.data.districts, function(i, district) {
                    var isSelected = district.name === district_db ? 'selected' : '';
                    districtSelect.append("<option data-id='" + district.code + "' value='" + district.name + "' " + isSelected + ">" + district.name + "</option>");
                });
                districtSelect.formSelect();
                
                // Nếu có giá trị mặc định, load phường xã
                if (district_db && district_db !== '') {
                    loadWards();
                }
            })
            .catch(function(error) {
                console.error('Error loading districts:', error);
                showNotification('❌ Không thể tải danh sách quận/huyện', 'error');
            });
    }

    // Hàm load phường xã
    function loadWards() {
        var districtId = $("#district").find(':selected').data('id');
        
        if (!districtId) return;

        $("#ward").empty().append("<option value='' disabled selected>Chọn phường/xã</option>");
        $("#ward").formSelect();
        
        axios.get("/api/get-district/" + districtId)
            .then(function(response) {
                var wardSelect = $("#ward");
                $.each(response.data.wards, function(i, ward) {
                    var isSelected = ward.name === ward_db ? 'selected' : '';
                    wardSelect.append("<option data-id='" + ward.code + "' value='" + ward.name + "' " + isSelected + ">" + ward.name + "</option>");
                });
                wardSelect.formSelect();
            })
            .catch(function(error) {
                console.error('Error loading wards:', error);
                showNotification('❌ Không thể tải danh sách phường/xã', 'error');
            });
    }
});
//  end quận huyện phường xã



// Xử lý khi chọn file
document.getElementById('upfile').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        // Kiểm tra loại file
        var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            showNotification('❌ Chỉ cho phép file JPG, PNG, GIF!', 'error');
            this.value = '';
            return;
        }
        
        // Kiểm tra kích thước file (800KB = 800 * 1024 bytes)
        if (file.size > 800 * 1024) {
            showNotification('❌ Kích thước file không được vượt quá 800KB!', 'error');
            this.value = '';
            return;
        }
        
      
        showNotification('📤 Đang tải ảnh...', 'info');
        
      
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            var preview = document.getElementById('imagePreview');
            preview.classList.remove('d-none');
            preview.style.opacity = '0';
            preview.style.transform = 'scale(0.8)';
            
          
            setTimeout(function() {
                preview.style.transition = 'all 0.3s ease';
                preview.style.opacity = '1';
                preview.style.transform = 'scale(1)';
            }, 100);
            
            showNotification('✅ Ảnh đã được tải thành công!', 'success');
        };
        reader.readAsDataURL(file);
    }
});

// Hàm reset image
function resetImage() {
    document.getElementById('upfile').value = '';
    document.getElementById('imagePreview').classList.add('d-none');
    document.getElementById('previewImg').src = '';
    showNotification('🔄 Đã reset ảnh!', 'info');
}

// Hàm hiển thị thông báo
function showNotification(message, type) {
    // Xóa thông báo cũ
    var existingNotification = document.querySelector('.custom-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
   
    var notification = document.createElement('div');
    notification.className = 'custom-notification ' + type;
    notification.innerHTML = message;
    
   
    document.body.appendChild(notification);
    
   
    setTimeout(function() {
        notification.classList.add('show');
    }, 100);
    
    
    setTimeout(function() {
        notification.classList.remove('show');
        setTimeout(function() {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Hàm reload lại địa chỉ sau khi update thành công
function reloadAddressAfterUpdate() {
    // Load lại provinces và set giá trị đã chọn
    axios.get("/api/get-provinces")
        .then(function(response) {
            var provinceSelect = $("#province");
            provinceSelect.empty();
            provinceSelect.append("<option value='' disabled>Chọn tỉnh/thành</option>");
            
            var selectedProvinceCode = null;
            $.each(response.data, function(i, province) {
                var isSelected = province.name === province_db;
                if (isSelected) {
                    selectedProvinceCode = province.code;
                }
                provinceSelect.append("<option data-id='"+ province.code + "' value='" + province.name + "' " + (isSelected ? 'selected' : '') + ">" + province.name + "</option>");
            });
            
            provinceSelect.formSelect();
            
            // Nếu có province được chọn, load district
            if (selectedProvinceCode && district_db) {
                loadDistrictAfterUpdate(selectedProvinceCode);
            }
        })
        .catch(function(error) {
            console.error('Error reloading provinces:', error);
        });
}

// Hàm load district sau khi update
function loadDistrictAfterUpdate(provinceCode) {
    axios.get("/api/get-province/" + provinceCode)
        .then(function(response) {
            var districtSelect = $("#district");
            districtSelect.empty();
            districtSelect.append("<option value='' disabled>Chọn quận/huyện</option>");
            
            var selectedDistrictCode = null;
            $.each(response.data.districts, function(i, district) {
                var isSelected = district.name === district_db;
                if (isSelected) {
                    selectedDistrictCode = district.code;
                }
                districtSelect.append("<option data-id='" + district.code + "' value='" + district.name + "' " + (isSelected ? 'selected' : '') + ">" + district.name + "</option>");
            });
            
            districtSelect.formSelect();
            
            // Nếu có district được chọn, load ward
            if (selectedDistrictCode && ward_db) {
                loadWardAfterUpdate(selectedDistrictCode);
            }
        })
        .catch(function(error) {
            console.error('Error reloading districts:', error);
        });
}

// Hàm load ward sau khi update
function loadWardAfterUpdate(districtCode) {
    axios.get("/api/get-district/" + districtCode)
        .then(function(response) {
            var wardSelect = $("#ward");
            wardSelect.empty();
            wardSelect.append("<option value='' disabled>Chọn phường/xã</option>");
            
            $.each(response.data.wards, function(i, ward) {
                var isSelected = ward.name === ward_db;
                wardSelect.append("<option value='" + ward.name + "' " + (isSelected ? 'selected' : '') + ">" + ward.name + "</option>");
            });
            
            wardSelect.formSelect();
        })
        .catch(function(error) {
            console.error('Error reloading wards:', error);
        });
}

// ==================== POSTS FUNCTIONALITY ====================

// Biến global cho pagination
var currentPage = 1;
var isLoading = false;
var hasMorePosts = true;

/**
 * Load posts from API
 */
function loadUserPosts(page = 1, append = false) {
    if (isLoading) return;
    
    isLoading = true;
    
    // Hiển thị loading indicator
    if (!append) {
        $('#posts-container').html('<div class="center-align py-5"><div class="preloader-wrapper small active"><div class="spinner-layer spinner-blue-only"><div class="circle-clipper left"><div class="circle"></div></div><div class="gap-patch"><div class="circle"></div></div><div class="circle-clipper right"><div class="circle"></div></div></div></div><p class="mt-3">Đang tải bài viết...</p></div>');
    } else {
        $('#load-more-btn').prop('disabled', true).html('<i class="material-icons left rotating">refresh</i>Đang tải...');
    }
    
    // Get current user ID from profile data
    const userId = $('#user-profile-data').data('user-id') || currentUserId;
    
    $.ajax({
        url: `/posts/user/${userId}`,
        method: 'GET',
        data: {
            page: page,
            per_page: 5
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.status === 200) {
                renderPosts(response.data, append);
                
                // Update pagination state
                currentPage = response.data.current_page;
                hasMorePosts = response.data.current_page < response.data.last_page;
                
                // Show/hide load more button
                if (hasMorePosts) {
                    $('#load-more-btn').show().prop('disabled', false).html('<i class="material-icons left">expand_more</i>Xem thêm');
                } else {
                    $('#load-more-btn').hide();
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading posts:', error);
            
            if (!append) {
                $('#posts-container').html(`
                    <div class="center-align py-5">
                        <i class="material-icons large red-text">error_outline</i>
                        <p class="mt-3">Không thể tải bài viết. Vui lòng thử lại sau.</p>
                        <button class="btn waves-effect waves-light" onclick="loadUserPosts(1, false)">
                            <i class="material-icons left">refresh</i>Thử lại
                        </button>
                    </div>
                `);
            } else {
                showNotification('❌ Không thể tải thêm bài viết', 'error');
                $('#load-more-btn').prop('disabled', false).html('<i class="material-icons left">expand_more</i>Xem thêm');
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
    var postsContainer = $('#posts-container');
    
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
        var postHtml = renderSinglePost(post);
        postsContainer.append(postHtml);
    });
}

/**
 * Render single post HTML
 */
function renderSinglePost(post) {
    var userAvatar = post.user.avatar === 'uploads/image/avatar_default.png' 
        ? '/' + post.user.avatar 
        : '/storage/' + post.user.avatar;
    
    // Privacy status display
    var privacyIcon = '';
    var privacyText = '';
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
    var postImages = '';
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
    
    var isLiked = post.is_liked_by_user;
    var likeIcon = isLiked ? 'favorite' : 'favorite_border';
    var likeColor = isLiked ? 'red-text' : '';
    
    return `
        <div class="row mt-5 post-item" data-post-id="${post.id}">
            <div class="col s1 pr-0 circle">
                <a href="#"><img class="responsive-img circle" src="${userAvatar}" alt="${post.user.name}"></a>
            </div>
            <div class="col s11">
                <div class="post-header">
                    <div class="user-info">
                        <a href="#">
                            <p class="m-0 user-name">
                                ${post.user.name}
                                <span class="grey-text time-ago">
                                    <i class="material-icons vertical-align-bottom">access_time</i>
                                    ${post.time_ago}
                                </span>
                            </p>
                        </a>
                        <div class="privacy-status">
                            <i class="material-icons tiny grey-text">${privacyIcon}</i>
                            <span class="grey-text small">${privacyText}</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col s12">
                        <div class="card card-border z-depth-2">
                            <div class="card-content">
                                <div class="post-content">
                                    <p>${post.content}</p>
                                </div>
                            </div>
                            ${postImages}
                        </div>
                        <div class="social-icon">
                            <span class="like-btn" data-post-id="${post.id}" style="cursor: pointer;">
                                <i class="material-icons vertical-align-bottom mr-1 ${likeColor}">${likeIcon}</i>
                                <span class="like-count">${post.like_count}</span>
                            </span>
                            <span class="comment-btn" data-post-id="${post.id}" style="cursor: pointer;">
                                <i class="material-icons vertical-align-bottom ml-3 mr-1">chat_bubble_outline</i>
                                <span class="comment-count">${post.comments_count}</span>
                            </span>
                            <span class="share-btn" data-post-id="${post.id}" style="cursor: pointer;">
                                <i class="material-icons vertical-align-bottom ml-3 mr-1">redo</i>
                                <span class="share-count">${post.shares_count}</span>
                            </span>
                        </div>
                        
                        <!-- Comment Section (Hidden by default) -->
                        <div class="comment-section mt-3" id="comment-section-${post.id}" style="display: none;">
                            <div class="row mb-2">
                                <div class="col s12">
                                    <div class="input-field">
                                        <textarea id="comment-input-${post.id}" class="materialize-textarea" placeholder="Viết bình luận..."></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col s12 right-align">
                                    <button class="btn-small waves-effect waves-light submit-comment-btn" data-post-id="${post.id}">
                                        <i class="material-icons left tiny">send</i>Gửi
                                    </button>
                                </div>
                            </div>
                            <div class="comments-list" id="comments-list-${post.id}">
                                <!-- Comments will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr class="mt-5">
    `;
}

/**
 * Load comments cho một post
 */
function loadComments(postId) {
    $.ajax({
        url: `/posts/${postId}`,
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.status === 200 && response.data.comments) {
                renderComments(postId, response.data.comments);
            }
        },
        error: function(xhr) {
            console.error('Error loading comments:', xhr);
        }
    });
}

/**
 * Render comments cho một post
 */
function renderComments(postId, comments) {
    const $commentsList = $('#comments-list-' + postId);
    $commentsList.empty();
    
    if (comments.length === 0) {
        $commentsList.html('<p class="grey-text center-align">Chưa có bình luận nào</p>');
        return;
    }
    
    comments.forEach(function(comment) {
        const userAvatar = comment.user.avatar === 'uploads/image/avatar_default.png' 
            ? '/' + comment.user.avatar 
            : '/storage/' + comment.user.avatar;
            
        const commentHtml = `
            <div class="comment-item mb-3" data-comment-id="${comment.id}">
                <div class="row mb-0">
                    <div class="col s1">
                        <img src="${userAvatar}" alt="${comment.user.name}" class="circle responsive-img">
                    </div>
                    <div class="col s11">
                        <p class="mb-0"><strong>${comment.user.name}</strong></p>
                        <p class="grey-text text-darken-2">${comment.message || comment.content || ''}</p>
                        <small class="grey-text">${comment.created_at}</small>
                    </div>
                </div>
            </div>
        `;
        $commentsList.append(commentHtml);
    });
}

/**
 * Thêm comment vào post
 */
function addComment(postId, content) {
    $.ajax({
        url: `/posts/${postId}/comments`,
        method: 'POST',
        data: {
            message: content  
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.status === 201 || response.status === 200) {
                showNotification('✅ Đã thêm bình luận!', 'success');
                
                // Clear input cho comment
                $('#comment-input-' + postId).val('');
                M.textareaAutoResize($('#comment-input-' + postId));
                
                // Update comment count cho một post
                const $commentCount = $(`.comment-btn[data-post-id="${postId}"] .comment-count`);
                const currentCount = parseInt($commentCount.text());
                $commentCount.text(currentCount + 1);
                
                // Reload comments cho một post
                loadComments(postId);
            } else {
                showNotification('❌ ' + (response.message || 'Có lỗi xảy ra!'), 'error');
            }
        },
        error: function(xhr) {
            console.error('Error adding comment:', xhr);
            let errorMsg = 'Có lỗi xảy ra khi thêm bình luận!';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            
            showNotification('❌ ' + errorMsg, 'error');
        }
    });
}

/**
 * Share post
 */
function sharePost(postId) {
    $.ajax({
        url: `/posts/${postId}/share`,
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.status === 201 || response.status === 200) {
                showNotification('✅ Đã chia sẻ bài viết!', 'success');
                
                // Update share count
                const $shareCount = $(`.share-btn[data-post-id="${postId}"] .share-count`);
                const currentCount = parseInt($shareCount.text());
                $shareCount.text(currentCount + 1);
            } else {
                showNotification('❌ ' + (response.message || 'Có lỗi xảy ra!'), 'error');
            }
        },
        error: function(xhr) {
            console.error('Error sharing post:', xhr);
            let errorMsg = 'Có lỗi xảy ra khi chia sẻ bài viết!';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            
            showNotification('❌ ' + errorMsg, 'error');
        }
    });
}

/**
 * Toggle like on post
 */
function toggleLike(postId) {
    $.ajax({
        url: `/posts/${postId}/like`,
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.status === 200) {
                var postElement = $(`.post-item[data-post-id="${postId}"]`);
                var likeBtn = postElement.find('.like-btn');
                var likeIcon = likeBtn.find('i');
                var likeCount = likeBtn.find('.like-count');
                
                if (response.data.is_liked) {
                    likeIcon.text('favorite').addClass('red-text');
                } else {
                    likeIcon.text('favorite_border').removeClass('red-text');
                }
                
                likeCount.text(response.data.like_count);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error toggling like:', error);
            showNotification('❌ Không thể thực hiện thao tác', 'error');
        }
    });
}

// Initialize khi document đã sẵn sàng
$(document).ready(function() {
    // Load posts khi tab Posts active
    var postsTab = $('#posts');
    if (postsTab.length > 0) {
        // Load posts khi tab Posts active
        loadUserPosts(1, false);
    }
    
    // Load posts khi click vào tab Posts
    $('a[href="#posts"]').on('click', function() {
        if ($('#posts-container').is(':empty')) {
            loadUserPosts(1, false);
        }
    });
    
    // Handle like button click (sự kiện delegation)
    $(document).on('click', '.like-btn', function() {
        var postId = $(this).data('post-id');
        toggleLike(postId);
    });
    
    // Handle comment button click (toggle comment section cho một post)
    $(document).on('click', '.comment-btn', function() {
        var postId = $(this).data('post-id');
        $('#comment-section-' + postId).slideToggle();
        
        // Load comments nếu chưa load
        if ($('#comments-list-' + postId).is(':empty')) {
            loadComments(postId);
        }
    });
    
    // Handle submit comment cho một post
    $(document).on('click', '.submit-comment-btn', function() {
        var postId = $(this).data('post-id');
        var content = $('#comment-input-' + postId).val().trim();
        
        if (!content) {
            showNotification('❌ Vui lòng nhập nội dung bình luận!', 'error');
            return;
        }
        
        addComment(postId, content);
    });
    
    // Handle share button click cho một post
    $(document).on('click', '.share-btn', function() {
        var postId = $(this).data('post-id');
        
        // Yêu cầu xác nhận
        if (confirm('Bạn có muốn chia sẻ bài viết này?')) {
            sharePost(postId);
        }
    });
    
    // Handle load more button cho một post
    $(document).on('click', '#load-more-btn', function() {
        loadUserPosts(currentPage + 1, true);
    });
    
    // ========== CREATE POST FUNCTIONALITY ==========
    
    var selectedImages = [];
    
    // Xử lý click button chọn ảnh
    $(document).on('click', '#select-images-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Select images button clicked!'); // Debug log
        
        // Check if input exists
        const fileInput = $('#post-images');
        console.log('File input found:', fileInput.length > 0); // Debug log
        
        if (fileInput.length > 0) {
            // Try multiple methods to trigger file input
            try {
                fileInput[0].click(); // Use native click
                console.log('Input file triggered with native click!'); // Debug log
            } catch (error) {
                console.error('Native click failed:', error);
                // Fallback to jQuery click
                fileInput.click();
                console.log('Input file triggered with jQuery click!'); // Debug log
            }
        } else {
            console.error('File input not found!');
        }
    });
    
    // xử lý chọn ảnh cho một post
    $(document).on('change', '#post-images', function(e) {
        console.log('File input changed!'); // Debug log
        const files = Array.from(e.target.files);
        console.log('Selected files:', files.length); // Debug log
        
        files.forEach(file => {
            if (file && file.type.startsWith('image/')) {
                selectedImages.push(file);
                console.log('Added image:', file.name); // Debug log
                
                // Tạo preview cho ảnh
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewHtml = `
                        <div class="image-preview-item" data-index="${selectedImages.length - 1}" style="position: relative; width: 100px; height: 100px; display: inline-block; margin: 5px;">
                            <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;">
                            <button type="button" class="btn-floating btn-small red remove-image-btn" 
                                    style="position: absolute; top: -10px; right: -10px; padding: 0; width: 24px; height: 24px; line-height: 24px;"
                                    data-index="${selectedImages.length - 1}">
                                <i class="material-icons" style="font-size: 16px; line-height: 24px;">close</i>
                            </button>
                        </div>
                    `;
                    $('#preview-container').append(previewHtml);
                };
                reader.readAsDataURL(file);
            }
        });
        
        if (selectedImages.length > 0) {
            $('#post-images-preview').show();
            $('#clear-post-btn').show();
        }
        
        // Reset input để có thể chọn lại cùng file
        $(this).val('');
    });
    
    // Xóa ảnh khỏi preview
    $(document).on('click', '.remove-image-btn', function() {
        const index = $(this).data('index');
        $(this).closest('.image-preview-item').remove();
        selectedImages.splice(index, 1);
        
        // Cập nhật indices
        $('.image-preview-item').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('.remove-image-btn').attr('data-index', i);
        });
        
        if (selectedImages.length === 0) {
            $('#post-images-preview').hide();
            $('#clear-post-btn').hide();
        }
    });
    
    // Clear form post
    $('#clear-post-btn').on('click', function() {
        $('#post-content').val('');
        $('#post-visibility').val('public');
        selectedImages = [];
        $('#preview-container').empty();
        $('#post-images-preview').hide();
        $(this).hide();
        M.textareaAutoResize($('#post-content'));
    });
    
    // ========== BANNER FUNCTIONS ==========
    
    // Function để edit banner
    window.editBanner = function() {
        // Tạo input file ẩn
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = function(e) {
            const file = e.target.files[0];
            if (file) {
                uploadBannerFile(file);
            }
        };
        input.click();
    };
    
    // Function để view banner fullscreen
    window.viewBanner = function() {
        const bannerImg = document.querySelector('.user-profile img.responsive-img');
        if (bannerImg) {
            // Tạo modal để xem ảnh fullscreen
            const modal = `
                <div id="banner-modal" style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0,0,0,0.9);
                    z-index: 9999;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                ">
                    <img src="${bannerImg.src}" style="
                        max-width: 90%;
                        max-height: 90%;
                        object-fit: contain;
                        border-radius: 8px;
                    ">
                    <button onclick="closeBannerModal()" style="
                        position: absolute;
                        top: 20px;
                        right: 20px;
                        background: rgba(255,255,255,0.9);
                        border: none;
                        border-radius: 50%;
                        width: 40px;
                        height: 40px;
                        cursor: pointer;
                        font-size: 20px;
                    ">&times;</button>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modal);
            
            // Close modal khi click outside
            document.getElementById('banner-modal').onclick = function(e) {
                if (e.target === this) {
                    closeBannerModal();
                }
            };
        }
    };
    
    // Function để upload banner
    window.uploadBanner = function() {
        editBanner(); 
    };
    
    // Function để close modal
    window.closeBannerModal = function() {
        const modal = document.getElementById('banner-modal');
        if (modal) {
            modal.remove();
        }
    };
    
    // Function để upload banner file
    function uploadBannerFile(file) {
        // Validate file
        if (!file.type.startsWith('image/')) {
            showNotification('❌ Vui lòng chọn file ảnh!', 'error');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) { // 5MB
            showNotification('❌ File ảnh không được vượt quá 5MB!', 'error');
            return;
        }
        
        // Show loading
        showNotification('⏳ Đang tải ảnh bìa lên...', 'info');
        
        // Preview ảnh mới ngay lập tức
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.user-profile img.responsive-img').src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Tạo FormData để upload
        const formData = new FormData();
        formData.append('banner', file);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        // Upload via AJAX
        $.ajax({
            url: '/users/update/banner',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showNotification('✅ Cập nhật ảnh bìa thành công!', 'success');
                } else {
                    showNotification('❌ ' + (response.message || 'Có lỗi xảy ra!'), 'error');
                }
            },
            error: function(xhr) {
                console.error('Banner upload error:', xhr);
                showNotification('❌ Không thể tải ảnh bìa lên!', 'error');
                
                // Revert ảnh về trạng thái cũ nếu có lỗi
                location.reload();
            }
        });
    }
    
    // Submit post cho một post
    $('#submit-post-btn').on('click', function() {
        const content = $('#post-content').val().trim();
        const visibility = $('#post-visibility').val();
        
        if (!content && selectedImages.length === 0) {
            showNotification('❌ Vui lòng nhập nội dung hoặc chọn ảnh!', 'error');
            return;
        }
        
      
        const formData = new FormData();
        formData.append('title', content.substring(0, 50));
        formData.append('content', content);
        formData.append('visibility', visibility);
        formData.append('post_type', selectedImages.length > 0 ? 'image' : 'text');
        
        // Thêm ảnh
        selectedImages.forEach((image, index) => {
            formData.append(`images[${index}]`, image);
        });
        
        // Disable button
        const $btn = $(this);
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="material-icons left">hourglass_empty</i>Đang đăng...');
        
        $.ajax({
            url: '/posts',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                if (response.status === 200 || response.status === 201) {
                    showNotification('✅ Đăng bài thành công!', 'success');
                    
                    // Clear form
                    $('#post-content').val('');
                    $('#post-visibility').val('public');
                    selectedImages = [];
                    $('#preview-container').empty();
                    $('#post-images-preview').hide();
                    $('#clear-post-btn').hide();
                    M.textareaAutoResize($('#post-content'));
                    
                    // Reload posts
                    loadUserPosts(1, false);
                } else {
                    showNotification('❌ ' + (response.message || 'Có lỗi xảy ra!'), 'error');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                let errorMsg = 'Có lỗi xảy ra khi đăng bài!';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMsg = errors.join(', ');
                }
                
                showNotification('❌ ' + errorMsg, 'error');
            },
            complete: function() {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    });

    // ==================== BANNER UPLOAD FUNCTIONALITY ====================
    
    // Trigger file input when banner overlay is clicked
    window.triggerBannerUpload = function() {
        document.getElementById('banner-upload-input').click();
    };
    
    // Handle banner file selection
    window.handleBannerUpload = function(input) {
        const file = input.files[0];
        if (!file) return;
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            showNotification('❌ Vui lòng chọn file hình ảnh!', 'error');
            return;
        }
        
        // Validate file size (max 5MB)
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            showNotification('❌ File quá lớn! Vui lòng chọn file nhỏ hơn 5MB.', 'error');
            return;
        }
        
        // Show preview and confirm
        previewBannerImage(file);
    };
    
    // Preview banner image before upload
    function previewBannerImage(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Create preview modal
            const modal = $(`
                <div id="banner-preview-modal" class="modal">
                    <div class="modal-content">
                        <h4>Xem trước ảnh bìa mới</h4>
                        <div class="banner-preview-container" style="position: relative; width: 100%; height: 200px; overflow: hidden; border-radius: 8px;">
                            <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;" alt="Banner Preview">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="modal-close waves-effect waves-red btn-flat">Hủy</button>
                        <button class="waves-effect waves-green btn" onclick="uploadBannerImage()">Cập nhật ảnh bìa</button>
                    </div>
                </div>
            `);
            
            $('body').append(modal);
            $('#banner-preview-modal').modal({
                dismissible: true,
                onCloseEnd: function() {
                    $('#banner-preview-modal').remove();
                    // Clear file input
                    document.getElementById('banner-upload-input').value = '';
                }
            }).modal('open');
        };
        reader.readAsDataURL(file);
    }
    
    // Upload banner image to server
    window.uploadBannerImage = function() {
        const fileInput = document.getElementById('banner-upload-input');
        const file = fileInput.files[0];
        
        if (!file) {
            showNotification('❌ Không tìm thấy file!', 'error');
            return;
        }
        
        const formData = new FormData();
        formData.append('banner', file);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        // Show loading
        const loadingHtml = '<i class="material-icons left">hourglass_empty</i>Đang tải lên...';
        $('#banner-preview-modal .modal-footer button:last-child').html(loadingHtml).prop('disabled', true);
        
        $.ajax({
            url: '/users/update/banner',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showNotification('✅ ' + response.message, 'success');
                    
                    // Update banner image in UI
                    $('.user-profile img.responsive-img').attr('src', response.banner_url + '?t=' + Date.now());
                    
                    // Close modal
                    $('#banner-preview-modal').modal('close');
                } else {
                    showNotification('❌ ' + response.message, 'error');
                }
            },
            error: function(xhr) {
                let errorMsg = 'Có lỗi xảy ra khi tải lên ảnh bìa!';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMsg = errors.join(', ');
                }
                
                showNotification('❌ ' + errorMsg, 'error');
            },
            complete: function() {
                $('#banner-preview-modal .modal-footer button:last-child')
                    .html('Cập nhật ảnh bìa')
                    .prop('disabled', false);
            }
        });
    };
    
    /**
     * Image Gallery Modal functionality for Profile page
     */
    let currentImages = [];
    let currentImageIndex = 0;
    
    // Handle click on image overlay (show more images)
    $(document).on('click', '.image-overlay, .more-images-overlay', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Image overlay clicked!'); // Debug log
        
        const postElement = $(this).closest('.post-item');
        const postId = postElement.data('post-id');
        
        console.log('Post ID:', postId); // Debug log
        
        // Get all images from this post
        const imageElements = postElement.find('.post-images-container img');
        currentImages = [];
        
        imageElements.each(function() {
            currentImages.push($(this).attr('src'));
        });
        
        console.log('Found images:', currentImages.length); // Debug log
        
        if (currentImages.length > 0) {
            currentImageIndex = 0;
            openImageGallery();
        }
    });
    
    // Handle click on individual images to open gallery
    $(document).on('click', '.post-images-container img', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const postElement = $(this).closest('.post-item');
        const imageElements = postElement.find('.post-images-container img');
        currentImages = [];
        
        imageElements.each(function() {
            currentImages.push($(this).attr('src'));
        });
        
        // Find the index of clicked image
        const clickedSrc = $(this).attr('src');
        currentImageIndex = currentImages.indexOf(clickedSrc);
        
        if (currentImageIndex === -1) currentImageIndex = 0;
        
        openImageGallery();
    });
    
    function openImageGallery() {
        if (currentImages.length === 0) return;
        
        updateModalImage();
        updateThumbnails();
        updateNavigationButtons();
        
        // Show modal using Materialize
        const modalElement = document.getElementById('imageGalleryModal');
        if (modalElement) {
            // Get or create modal instance
            let instance = M.Modal.getInstance(modalElement);
            
            if (!instance) {
                // Initialize modal with custom options
                instance = M.Modal.init(modalElement, {
                    dismissible: true,
                    opacity: 0.5,
                    inDuration: 300,
                    outDuration: 200,
                    startingTop: '4%',
                    endingTop: '10%'
                });
            }
            
            // Open the modal
            instance.open();
        }
    }
    
    function updateModalImage() {
        const mainImage = document.getElementById('modalMainImage');
        const imageCounter = document.getElementById('imageCounter');
        
        if (!mainImage || !imageCounter) return;
        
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
        if (!thumbnailStrip) return;
        
        thumbnailStrip.innerHTML = '';
        
        currentImages.forEach((imageSrc, index) => {
            const thumbnailDiv = document.createElement('div');
            thumbnailDiv.className = `thumbnail-item ${index === currentImageIndex ? 'active' : ''}`;
            thumbnailDiv.innerHTML = `<img src="${imageSrc}" alt="Thumbnail ${index + 1}">`;
            thumbnailDiv.style.cssText = 'cursor: pointer; border: 2px solid ' + (index === currentImageIndex ? '#26a69a' : 'transparent') + '; border-radius: 4px; min-width: 80px; max-width: 80px; height: 80px; overflow: hidden;';
            
            thumbnailDiv.querySelector('img').style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
            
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
        
        if (!prevBtn || !nextBtn) return;
        
        prevBtn.disabled = currentImageIndex === 0;
        nextBtn.disabled = currentImageIndex === currentImages.length - 1;
        
        // Add visual feedback for disabled state
        if (prevBtn.disabled) {
            prevBtn.style.opacity = '0.5';
            prevBtn.style.cursor = 'not-allowed';
        } else {
            prevBtn.style.opacity = '1';
            prevBtn.style.cursor = 'pointer';
        }
        
        if (nextBtn.disabled) {
            nextBtn.style.opacity = '0.5';
            nextBtn.style.cursor = 'not-allowed';
        } else {
            nextBtn.style.opacity = '1';
            nextBtn.style.cursor = 'pointer';
        }
    }
    
    // Navigation button handlers
    $(document).on('click', '#prevImageBtn', function() {
        if (currentImageIndex > 0) {
            currentImageIndex--;
            updateModalImage();
            updateThumbnails();
            updateNavigationButtons();
        }
    });
    
    $(document).on('click', '#nextImageBtn', function() {
        if (currentImageIndex < currentImages.length - 1) {
            currentImageIndex++;
            updateModalImage();
            updateThumbnails();
            updateNavigationButtons();
        }
    });
    
    // Keyboard navigation
    $(document).on('keydown', function(e) {
        const modalElement = document.getElementById('imageGalleryModal');
        if (modalElement && modalElement.classList.contains('open')) {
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
            } else if (e.key === 'Escape') {
                const instance = M.Modal.getInstance(modalElement);
                if (instance) instance.close();
            }
        }
    });
});
