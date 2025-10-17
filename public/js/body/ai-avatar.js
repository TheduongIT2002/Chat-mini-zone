// AI Avatar Generator JavaScript
let selectedStyle = 'realistic';
let currentAvatarId = null;

$(document).ready(function() {
    // Initialize modal
    $('.modal').modal({
        dismissible: true,
        opacity: 0.5,
        inDuration: 300,
        outDuration: 200,
        startingTop: '4%',
        endingTop: '10%'
    });

    // Initialize tabs
    $('.tabs').tabs();

    // Load available styles
    loadAvailableStyles();

    // Load avatar history when opening history tab
    $('a[href="#history-tab"]').on('click', function() {
        loadAvatarHistory();
    });

    // Generate Avatar Button
    $('#generateAvatarBtn').on('click', function() {
        generateAvatar();
    });

    // Set as Avatar Button
    $('#setAsAvatarBtn').on('click', function() {
        setAsAvatar(currentAvatarId);
    });

    // Download Avatar Button
    $('#downloadAvatarBtn').on('click', function() {
        downloadAvatar(currentAvatarId);
    });
});

/**
 * Load available AI styles
 */
function loadAvailableStyles() {
    $.ajax({
        url: '/users/ai-avatar/styles',
        method: 'GET',
        success: function(response) {
            if (response.success && response.data) {
                renderStyleGrid(response.data);
            }
        },
        error: function(xhr) {
            console.error('Failed to load styles:', xhr);
            M.toast({html: 'Failed to load AI styles', classes: 'red'});
        }
    });
}

/**
 * Render style selection grid
 */
function renderStyleGrid(styles) {
    const styleGrid = $('#styleGrid');
    styleGrid.empty();

    styles.forEach(function(style) {
        const styleCard = $(`
            <div class="ai-style-card ${style.value === selectedStyle ? 'active' : ''}" data-style="${style.value}">
                <div class="style-icon">${style.icon}</div>
                <div class="style-label">${style.label}</div>
            </div>
        `);

        styleCard.on('click', function() {
            $('.ai-style-card').removeClass('active');
            $(this).addClass('active');
            selectedStyle = $(this).data('style');
        });

        styleGrid.append(styleCard);
    });
}

/**
 * Generate AI Avatar
 */
function generateAvatar() {
    const prompt = $('#ai-prompt').val().trim();

    if (!prompt) {
        M.toast({html: 'Please describe your avatar!', classes: 'orange'});
        return;
    }

    if (prompt.length < 3) {
        M.toast({html: 'Please provide a more detailed description', classes: 'orange'});
        return;
    }

    // Show loading state
    $('#generateAvatarBtn').prop('disabled', true);
    $('#loadingState').show();
    $('#generatedResult').hide();

    $.ajax({
        url: '/users/ai-avatar/generate',
        method: 'POST',
        data: {
            prompt: prompt,
            style: selectedStyle,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $('#loadingState').hide();
            $('#generateAvatarBtn').prop('disabled', false);

            if (response.success && response.data) {
                // Show generated result
                currentAvatarId = response.data.id;
                $('#generatedImage').attr('src', response.data.image_url);
                $('#generationInfo').text(`Generated in ${response.data.generation_time} seconds`);
                $('#generatedResult').show();

                M.toast({html: response.message, classes: 'green'});
            } else {
                M.toast({html: response.message || 'Failed to generate avatar', classes: 'red'});
            }
        },
        error: function(xhr) {
            $('#loadingState').hide();
            $('#generateAvatarBtn').prop('disabled', false);

            let errorMessage = 'Failed to generate avatar. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }

            M.toast({html: errorMessage, classes: 'red'});
            console.error('Generation error:', xhr);
        }
    });
}

/**
 * Set generated avatar as profile avatar
 */
function setAsAvatar(avatarId) {
    if (!avatarId) {
        M.toast({html: 'No avatar selected', classes: 'orange'});
        return;
    }

    $('#setAsAvatarBtn').prop('disabled', true);

    $.ajax({
        url: '/users/ai-avatar/set-avatar',
        method: 'POST',
        data: {
            avatar_id: avatarId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $('#setAsAvatarBtn').prop('disabled', false);

            if (response.success) {
                M.toast({html: response.message, classes: 'green'});
                
                // Update avatar preview on profile page
                if (response.data && response.data.avatar_url) {
                    $('#previewImg').attr('src', response.data.avatar_url);
                    $('.user-section-negative-margin img.circle').attr('src', response.data.avatar_url);
                }

                // Close modal after a short delay
                setTimeout(function() {
                    $('#aiAvatarModal').modal('close');
                    location.reload(); // Reload to update avatar everywhere
                }, 1500);
            } else {
                M.toast({html: response.message || 'Failed to set avatar', classes: 'red'});
            }
        },
        error: function(xhr) {
            $('#setAsAvatarBtn').prop('disabled', false);
            M.toast({html: 'Failed to set avatar. Please try again.', classes: 'red'});
            console.error('Set avatar error:', xhr);
        }
    });
}

/**
 * Download generated avatar
 */
function downloadAvatar(avatarId) {
    if (!avatarId) {
        M.toast({html: 'No avatar selected', classes: 'orange'});
        return;
    }

    window.location.href = `/users/ai-avatar/download/${avatarId}`;
    M.toast({html: 'Downloading avatar...', classes: 'blue'});
}

/**
 * Load avatar history
 */
function loadAvatarHistory() {
    $.ajax({
        url: '/users/ai-avatar/history',
        method: 'GET',
        success: function(response) {
            if (response.success && response.data) {
                if (response.data.length > 0) {
                    renderAvatarHistory(response.data);
                    $('#noHistory').hide();
                    $('#avatarHistory').show();
                } else {
                    $('#avatarHistory').hide();
                    $('#noHistory').show();
                }
            }
        },
        error: function(xhr) {
            console.error('Failed to load history:', xhr);
            M.toast({html: 'Failed to load avatar history', classes: 'red'});
        }
    });
}

/**
 * Render avatar history
 */
function renderAvatarHistory(avatars) {
    const historyGrid = $('#avatarHistory');
    historyGrid.empty();

    avatars.forEach(function(avatar) {
        const historyCard = $(`
            <div class="ai-history-card ${avatar.is_current ? 'current-avatar' : ''}">
                <div class="history-image-wrapper">
                    <img src="${avatar.image_url}" alt="${avatar.prompt}">
                    ${avatar.is_current ? '<span class="current-badge">Current</span>' : ''}
                </div>
                <div class="history-info">
                    <p class="history-prompt">${truncateText(avatar.prompt, 50)}</p>
                    <small class="history-meta">
                        <span class="style-badge">${avatar.style}</span>
                        <span class="time-badge">${avatar.created_at}</span>
                    </small>
                </div>
                <div class="history-actions">
                    <button class="btn-small waves-effect waves-light green" onclick="setAsAvatar(${avatar.id})">
                        <i class="material-icons">check</i>
                    </button>
                    <button class="btn-small waves-effect waves-light blue" onclick="downloadAvatar(${avatar.id})">
                        <i class="material-icons">download</i>
                    </button>
                    <button class="btn-small waves-effect waves-light red" onclick="deleteAvatar(${avatar.id})">
                        <i class="material-icons">delete</i>
                    </button>
                </div>
            </div>
        `);

        historyGrid.append(historyCard);
    });
}

/**
 * Delete avatar from history
 */
function deleteAvatar(avatarId) {
    if (!confirm('Are you sure you want to delete this avatar?')) {
        return;
    }

    $.ajax({
        url: '/users/ai-avatar/delete',
        method: 'DELETE',
        data: {
            avatar_id: avatarId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                M.toast({html: response.message, classes: 'green'});
                loadAvatarHistory(); // Reload history
            } else {
                M.toast({html: response.message || 'Failed to delete avatar', classes: 'red'});
            }
        },
        error: function(xhr) {
            M.toast({html: 'Failed to delete avatar. Please try again.', classes: 'red'});
            console.error('Delete error:', xhr);
        }
    });
}

/**
 * Truncate text to specified length
 */
function truncateText(text, maxLength) {
    if (text.length <= maxLength) {
        return text;
    }
    return text.substring(0, maxLength) + '...';
}

