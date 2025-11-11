/**
 * WebRTC Call Management with Firebase Realtime Database
 * Replaces Pusher/Echo-based implementation
 */

let peerConnection = null;
let localStream = null;
let remoteStream = null;
let currentCall = null;
let callTimer = null;
let callStartTime = null;
let isMuted = false;
let isVideoEnabled = true;

// ICE servers configuration (STUN/TURN servers)
const iceServers = {
    iceServers: [
        { urls: 'stun:stun.l.google.com:19302' },
        { urls: 'stun:stun1.l.google.com:19302' },
        { urls: 'stun:stun2.l.google.com:19302' },
    ]
};

/**
 * Initialize WebRTC with Firebase
 */
$(document).ready(function() {
    console.log('🔥 Initializing Firebase WebRTC for user:', currentUserId);
    
    // Wait for Firebase to be initialized
    waitForFirebase().then(() => {
        console.log('🔥 Firebase ready, setting up call listeners...');
        
        // Listen for incoming calls
        window.firebaseManager.listenForIncomingCalls(currentUserId, (call) => {
            console.log('🔔 Incoming call from Firebase:', call);
            handleIncomingCall(call);
        });

        console.log('✅ Firebase WebRTC Call system initialized');
    });
});

/**
 * Wait for Firebase to be initialized
 */
function waitForFirebase() {
    return new Promise((resolve) => {
        const checkFirebase = setInterval(() => {
            if (window.firebaseManager && window.firebaseManager.currentUser) {
                clearInterval(checkFirebase);
                resolve();
            }
        }, 100);
    });
}

/**
 * Initiate a new call (audio or video)
 */
async function initiateCall(receiverId, type) {
    try {
        console.log(`🔥 Initiating ${type} call to user ${receiverId}`);

        // Get user media first
        const constraints = {
            audio: true,
            video: type === 'video'
        };

        localStream = await navigator.mediaDevices.getUserMedia(constraints);
        console.log('Got local stream');

        // Call API to initiate call (Laravel will create DB record)
        const response = await $.ajax({
            url: routeCallInitiate,
            type: 'POST',
            data: {
                receiver_id: receiverId,
                type: type,
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        currentCall = response.call;
        console.log('Call initiated:', currentCall);

        // Create call notification in Firebase
        await window.firebaseManager.createCall(currentCall.id, {
            caller_id: currentUserId,
            receiver_id: receiverId,
            caller_name: currentCall.caller.name,
            caller_avatar: currentCall.caller.avatar_url,
            type: type
        });

        // Show outgoing call modal
        showOutgoingCallModal(currentCall);

        // Listen for call status changes
        window.firebaseManager.listenForCallStatus(currentCall.id, (call) => {
            if (call.status === 'accepted') {
                handleCallAccepted();
            } else if (call.status === 'rejected' || call.status === 'cancelled') {
                handleCallEnded({ call_id: currentCall.id });
            }
        });

        // Listen for WebRTC signals
        window.firebaseManager.listenForSignals(currentCall.id, (signal) => {
            handleFirebaseSignal(signal);
        });

        // Create peer connection
        await createPeerConnection();

        // Add local stream to peer connection
        localStream.getTracks().forEach(track => {
            peerConnection.addTrack(track, localStream);
        });

        // Create and send offer
        const offer = await peerConnection.createOffer();
        await peerConnection.setLocalDescription(offer);

        // Send offer via Firebase
        await window.firebaseManager.sendSignal(currentCall.id, 'offer', offer);

        console.log('🔥 Offer sent via Firebase');

    } catch (error) {
        console.error('Error initiating call:', error);
        
        // Hiển thị lỗi cụ thể hơn
        let errorMessage = 'Không thể khởi tạo cuộc gọi. ';
        
        if (error.name === 'NotAllowedError') {
            errorMessage += 'Vui lòng cấp quyền truy cập microphone/camera trong trình duyệt.';
        } else if (error.name === 'NotFoundError') {
            errorMessage += 'Không tìm thấy microphone/camera. Vui lòng kiểm tra thiết bị.';
        } else if (error.name === 'NotReadableError') {
            errorMessage += 'Microphone/camera đang được sử dụng bởi ứng dụng khác.';
        } else if (error.name === 'OverconstrainedError') {
            errorMessage += 'Thiết bị không hỗ trợ cấu hình yêu cầu.';
        } else if (error.name === 'SecurityError') {
            errorMessage += 'Lỗi bảo mật. Vui lòng sử dụng HTTPS hoặc localhost.';
        } else {
            errorMessage += error.message || 'Lỗi không xác định.';
        }
        
        alert(errorMessage);
        cleanupCall();
    }
}

/**
 * Handle incoming call notification from Firebase
 */
function handleIncomingCall(call) {
    console.log('🔔 Handling incoming call:', call);
    
    currentCall = {
        id: call.call_id,
        caller_id: call.caller_id,
        receiver_id: call.receiver_id,
        type: call.type,
        status: call.status,
        caller: {
            name: call.caller_name,
            avatar_url: call.caller_avatar
        }
    };

    // Show incoming call modal
    showIncomingCallModal(currentCall);

    // Play ringtone
    playRingtone();

    // Listen for WebRTC signals
    window.firebaseManager.listenForSignals(currentCall.id, (signal) => {
        handleFirebaseSignal(signal);
    });
}

/**
 * Accept incoming call
 */
async function acceptCall() {
    try {
        console.log('📞 Accepting call:', currentCall.id);

        // Stop ringtone
        stopRingtone();

        // Get user media
        const constraints = {
            audio: true,
            video: currentCall.type === 'video'
        };

        localStream = await navigator.mediaDevices.getUserMedia(constraints);
        console.log('Got local stream');

        // Update call status in Firebase
        await window.firebaseManager.updateCallStatus(currentCall.id, 'accepted');

        // Call API to accept call
        await $.ajax({
            url: routeCallAccept.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Hide incoming call modal, show active call modal
        $('#incomingCallModal').modal('hide');
        showActiveCallModal(currentCall);

        // Create peer connection
        await createPeerConnection();

        // Add local stream to peer connection
        localStream.getTracks().forEach(track => {
            peerConnection.addTrack(track, localStream);
        });

        // Start call timer
        startCallTimer();

        console.log('✅ Call accepted');

    } catch (error) {
        console.error('Error accepting call:', error);
        
        // Hiển thị lỗi cụ thể hơn
        let errorMessage = 'Không thể chấp nhận cuộc gọi. ';
        
        if (error.name === 'NotAllowedError') {
            errorMessage += 'Vui lòng cấp quyền truy cập microphone/camera trong trình duyệt.';
        } else if (error.name === 'NotFoundError') {
            errorMessage += 'Không tìm thấy microphone/camera. Vui lòng kiểm tra thiết bị.';
        } else if (error.name === 'NotReadableError') {
            errorMessage += 'Microphone/camera đang được sử dụng bởi ứng dụng khác.';
        } else if (error.name === 'SecurityError') {
            errorMessage += 'Lỗi bảo mật. Vui lòng sử dụng HTTPS hoặc localhost.';
        } else {
            errorMessage += error.message || 'Lỗi không xác định.';
        }
        
        alert(errorMessage);
        endCall();
    }
}

/**
 * Handle call accepted (for caller)
 */
async function handleCallAccepted() {
    console.log('✅ Call accepted by receiver');

    // Hide outgoing call modal, show active call modal
    $('#outgoingCallModal').modal('hide');
    showActiveCallModal(currentCall);

    // Start call timer
    startCallTimer();
}

/**
 * Reject incoming call
 */
async function rejectCall() {
    try {
        console.log('❌ Rejecting call:', currentCall.id);

        // Stop ringtone
        stopRingtone();

        // Update status in Firebase
        await window.firebaseManager.updateCallStatus(currentCall.id, 'rejected');

        // Call API to reject call
        await $.ajax({
            url: routeCallReject.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Clean up
        cleanupCall();

        // Hide modal
        $('#incomingCallModal').modal('hide');

    } catch (error) {
        console.error('Error rejecting call:', error);
    }
}

/**
 * Cancel outgoing call
 */
async function cancelCall() {
    try {
        console.log('❌ Cancelling call:', currentCall.id);

        // Update status in Firebase
        await window.firebaseManager.updateCallStatus(currentCall.id, 'cancelled');

        // Call API to cancel call
        await $.ajax({
            url: routeCallCancel.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Clean up
        cleanupCall();

        // Hide modal
        $('#outgoingCallModal').modal('hide');

    } catch (error) {
        console.error('Error cancelling call:', error);
    }
}

/**
 * End active call
 */
async function endCall() {
    try {
        console.log('📴 Ending call:', currentCall.id);

        // Update status in Firebase
        await window.firebaseManager.updateCallStatus(currentCall.id, 'ended');

        // Call API to end call
        await $.ajax({
            url: routeCallEnd.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Clean up
        cleanupCall();

        // Hide modal
        $('#activeCallModal').modal('hide');

    } catch (error) {
        console.error('Error ending call:', error);
    }
}

/**
 * Handle call ended event
 */
function handleCallEnded(data) {
    console.log('📴 Call ended:', data);

    // Stop ringtone
    stopRingtone();

    // Clean up
    cleanupCall();

    // Hide all modals
    $('#incomingCallModal').modal('hide');
    $('#outgoingCallModal').modal('hide');
    $('#activeCallModal').modal('hide');

    // Show notification
    showNotification('Cuộc gọi đã kết thúc', 'info');
}

/**
 * Create WebRTC peer connection
 */
async function createPeerConnection() {
    peerConnection = new RTCPeerConnection(iceServers);

    // Handle ICE candidates
    peerConnection.onicecandidate = (event) => {
        if (event.candidate) {
            console.log('🧊 New ICE candidate');
            window.firebaseManager.sendSignal(currentCall.id, 'ice-candidate', event.candidate);
        }
    };

    // Handle remote stream
    peerConnection.ontrack = (event) => {
        console.log('🎥 Received remote track');
        remoteStream = event.streams[0];
        
        // Display remote video/audio
        const remoteVideo = document.getElementById('remoteVideo');
        if (remoteVideo) {
            remoteVideo.srcObject = remoteStream;
        }
    };

    // Handle connection state change
    peerConnection.onconnectionstatechange = () => {
        console.log('Connection state:', peerConnection.connectionState);
        
        if (peerConnection.connectionState === 'disconnected' || 
            peerConnection.connectionState === 'failed') {
            endCall();
        }
    };

    // Display local video
    const localVideo = document.getElementById('localVideo');
    if (localVideo && localStream) {
        localVideo.srcObject = localStream;
    }

    console.log('✅ Peer connection created');
}

/**
 * Handle WebRTC signal from Firebase
 */
async function handleFirebaseSignal(signal) {
    try {
        console.log('📡 Handling Firebase signal:', signal.type);

        if (!peerConnection) {
            console.log('⚠️ Peer connection not ready yet, waiting...');
            // Wait a bit and retry
            setTimeout(() => handleFirebaseSignal(signal), 500);
            return;
        }

        switch (signal.type) {
            case 'offer':
                await peerConnection.setRemoteDescription(new RTCSessionDescription(signal.data));
                const answer = await peerConnection.createAnswer();
                await peerConnection.setLocalDescription(answer);
                await window.firebaseManager.sendSignal(currentCall.id, 'answer', answer);
                console.log('📡 Answer sent');
                break;

            case 'answer':
                await peerConnection.setRemoteDescription(new RTCSessionDescription(signal.data));
                console.log('📡 Answer received and set');
                break;

            case 'ice-candidate':
                await peerConnection.addIceCandidate(new RTCIceCandidate(signal.data));
                console.log('🧊 ICE candidate added');
                break;

            default:
                console.warn('Unknown signal type:', signal.type);
        }
    } catch (error) {
        console.error('Error handling signal:', error);
    }
}

/**
 * Toggle mute/unmute
 */
function toggleMute() {
    if (!localStream) return;

    const audioTrack = localStream.getAudioTracks()[0];
    if (audioTrack) {
        isMuted = !isMuted;
        audioTrack.enabled = !isMuted;

        const muteBtn = $('#muteBtn');
        if (isMuted) {
            muteBtn.html('<i class="fas fa-microphone-slash"></i> Bật mic');
        } else {
            muteBtn.html('<i class="fas fa-microphone"></i> Tắt mic');
        }

        console.log('🎤 Mute:', isMuted);
    }
}

/**
 * Toggle video on/off (for video calls)
 */
function toggleVideo() {
    if (!localStream) return;

    const videoTrack = localStream.getVideoTracks()[0];
    if (videoTrack) {
        isVideoEnabled = !isVideoEnabled;
        videoTrack.enabled = isVideoEnabled;

        const videoBtn = $('#videoBtn');
        if (isVideoEnabled) {
            videoBtn.html('<i class="fas fa-video"></i> Tắt camera');
        } else {
            videoBtn.html('<i class="fas fa-video-slash"></i> Bật camera');
        }

        console.log('🎥 Video:', isVideoEnabled);
    }
}

/**
 * Cleanup call resources
 */
function cleanupCall() {
    console.log('🧹 Cleaning up call resources');

    // Stop call timer
    if (callTimer) {
        clearInterval(callTimer);
        callTimer = null;
    }

    // Stop local stream
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
        localStream = null;
    }

    // Close peer connection
    if (peerConnection) {
        peerConnection.close();
        peerConnection = null;
    }

    // Clear remote stream
    remoteStream = null;

    // Stop Firebase listeners
    if (currentCall) {
        window.firebaseManager.stopListening(`call_status_${currentCall.id}`);
        window.firebaseManager.stopListening(`signals_${currentCall.id}`);
        
        // Delete call from Firebase
        window.firebaseManager.deleteCall(currentCall.id);
        window.firebaseManager.clearSignals(currentCall.id);
    }

    // Reset state
    currentCall = null;
    isMuted = false;
    isVideoEnabled = true;
}

/**
 * Start call timer
 */
function startCallTimer() {
    callStartTime = Date.now();
    
    callTimer = setInterval(() => {
        const elapsed = Date.now() - callStartTime;
        const minutes = Math.floor(elapsed / 60000);
        const seconds = Math.floor((elapsed % 60000) / 1000);
        
        const timeString = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        $('#callTimer').text(timeString);
    }, 1000);
}

/**
 * Show outgoing call modal
 */
function showOutgoingCallModal(call) {
    const modal = $('#outgoingCallModal');
    modal.find('.caller-name').text(call.receiver.name);
    modal.find('.caller-avatar').attr('src', call.receiver.avatar_url);
    modal.find('.call-type').text(call.type === 'video' ? 'Video Call' : 'Voice Call');
    modal.modal('show');
}

/**
 * Show incoming call modal
 */
function showIncomingCallModal(call) {
    const modal = $('#incomingCallModal');
    modal.find('.caller-name').text(call.caller.name);
    modal.find('.caller-avatar').attr('src', call.caller.avatar_url);
    modal.find('.call-type').text(call.type === 'video' ? 'Video Call' : 'Voice Call');
    modal.modal('show');
}

/**
 * Show active call modal
 */
function showActiveCallModal(call) {
    const modal = $('#activeCallModal');
    const otherPerson = call.caller_id == currentUserId ? call.receiver : call.caller;
    
    modal.find('.caller-name').text(otherPerson.name);
    modal.find('.caller-avatar').attr('src', otherPerson.avatar_url);
    modal.find('.call-type').text(call.type === 'video' ? 'Video Call' : 'Voice Call');
    modal.modal('show');
}

/**
 * Ringtone helpers
 */
let ringtoneAudio = null;

function playRingtone() {
    ringtoneAudio = new Audio('/audio/ringtone.mp3');
    ringtoneAudio.loop = true;
    ringtoneAudio.play().catch(err => console.log('Ringtone play error:', err));
}

function stopRingtone() {
    if (ringtoneAudio) {
        ringtoneAudio.pause();
        ringtoneAudio = null;
    }
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    // You can use your existing notification system here
    console.log(`📢 ${message}`);
}

// Export functions for use in other scripts
window.initiateCall = initiateCall;
window.acceptCall = acceptCall;
window.rejectCall = rejectCall;
window.cancelCall = cancelCall;
window.endCall = endCall;
window.toggleMute = toggleMute;
window.toggleVideo = toggleVideo;

console.log('🔥 Firebase WebRTC module loaded');

