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
                    $("#name").val(response.data.name);
                    $("#email").val(response.data.email);
                    $("#phone").val(response.data.phone);
                    $("#address").val(response.data.address);
                    $("#province").val(response.data.province);
                    $("#district").val(response.data.district);
                    $("#ward").val(response.data.ward);
                    
                    // Cập nhật avatar nếu có
                    if (response.data.avatar) {
                        $('.user-avatar').attr('src', response.data.avatar);
                        showNotification('🖼️ Avatar đã được cập nhật!', 'success');
                    }
                }
                
                // Reset form sau khi thành công
                resetImage();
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



// xử lý call api quận huyện phường xã
$(document).ready(function () {

    $.getJSON("https://provinces.open-api.vn/api/p/", function(provinces) {
        var provinceSelect = $("#province");
        provinceSelect.empty();
        provinceSelect.append("<option value='trống'>Chọn tỉnh/thành</option>");
        $.each(provinces, function(i, province) {
            provinceSelect.append("<option data-id='"+ province.code + "'  value='" + province.name + "'>" + province.name + "</option>");
        });
        provinceSelect.formSelect();
    });

    $("#province").change(function() {
        var selectedValue = $(this).val();
        // Reset danh sách quận/huyện và phường/xã
        $("#district").empty().append("<option value='trống'>Chọn quận/huyện</option>");
        $("#ward").empty().append("<option value='trống'>Chọn phường/xã</option>");

        $("#district").formSelect();
        $("#ward").formSelect();



        // Nếu chọn tỉnh cụ thể, lấy dữ liệu quận/huyện từ API
        var provinceId = $(this).find(":selected").data("id");
        axios.get("/api/get-province/" + provinceId)
            .then(function(response) {
                var districtSelect = $("#district");
                $.each(response.data.districts, function(i, district) {
                    districtSelect.append("<option data-id='" + district.code + "' value='" + district.name + "'>" + district.name + "</option>");
                });
                districtSelect.formSelect();
            })
            .catch(function(error) {
                console.log(error);
            });
    });



    $("#district").change(function() {
        var districtId =  $(this).find(':selected').data('id');

        $("#ward").empty(); // Reset danh sách phường/xã
        $("#ward").append("<option value='trống'>Chọn phường/xã</option>");
        $("#ward").formSelect();
        axios.get("/api/get-district/" + districtId)
            .then(function(response) {
                var wardSelect = $("#ward");
                $.each(response.data.wards, function(i, ward) {
                    wardSelect.append("<option data-id='" + ward.code + "' value='" + ward.name + "'>" + ward.name + "</option>");
                });
                wardSelect.formSelect();
            })
            .catch(function(error) {
                console.log(error);
            });
    });
});
//  end quận huyện phường xã

// Hàm reset image (cần thiết cho button Reset)
function resetImage() {
    const upfile = document.getElementById('upfile');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (upfile) {
        upfile.value = '';
    }
    if (previewImg) {
        previewImg.src = '';
    }
    if (imagePreview) {
        imagePreview.classList.add('d-none');
    }
    
    showNotification('🔄 Đã reset ảnh!', 'info');
}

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
        
        // Hiển thị loading
        showNotification('📤 Đang tải ảnh...', 'info');
        
        // Hiển thị preview với animation
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            var preview = document.getElementById('imagePreview');
            preview.classList.remove('d-none');
            preview.style.opacity = '0';
            preview.style.transform = 'scale(0.8)';
            
            // Animation fade in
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
    
    // Tạo thông báo mới
    var notification = document.createElement('div');
    notification.className = 'custom-notification ' + type;
    notification.innerHTML = message;
    
    // Thêm vào body
    document.body.appendChild(notification);
    
    // Animation hiển thị
    setTimeout(function() {
        notification.classList.add('show');
    }, 100);
    
    // Tự động ẩn sau 3 giây
    setTimeout(function() {
        notification.classList.remove('show');
        setTimeout(function() {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}
