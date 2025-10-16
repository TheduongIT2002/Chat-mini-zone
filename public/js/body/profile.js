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
    var frm = $("#frm_change_password");
    var formData = new FormData(frm[0]);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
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
            }else {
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
