// WebRTC Call Management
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
 * Initialize WebRTC listening for incoming calls
 */
$(document).ready(function() {
    console.log('🔵 Initializing WebRTC for user:', currentUserId);
    console.log('🔵 Subscribing to channel: call.' + currentUserId);
    
    // Listen for incoming calls
    Echo.private(`call.${currentUserId}`)
        .listen('CallInitiated', (data) => {
            console.log('🔔 CallInitiated event received:', data);
            handleIncomingCall(data);
        })
        .listen('CallAnswered', (data) => {
            console.log('✅ CallAnswered event received:', data);
            handleCallAnswered(data);
        })
        .listen('CallEnded', (data) => {
            console.log('❌ CallEnded event received:', data);
            handleCallEnded(data);
        })
        .listen('WebRTCSignal', (data) => {
            console.log('📡 WebRTCSignal event received:', data);
            handleWebRTCSignal(data);
        });

    console.log('✅ WebRTC Call system initialized');
});

/**
 * Initiate a new call (audio or video)
 */
async function initiateCall(receiverId, type) {
    try {
        console.log(`Initiating ${type} call to user ${receiverId}`);

        // Get user media first
        const constraints = {
            audio: true,
            video: type === 'video'
        };

        localStream = await navigator.mediaDevices.getUserMedia(constraints);
        console.log('Got local stream');

        // Call API to initiate call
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

        // Show outgoing call modal
        showOutgoingCallModal(currentCall);

        // Create peer connection
        await createPeerConnection();

        // Add local stream to peer connection
        localStream.getTracks().forEach(track => {
            peerConnection.addTrack(track, localStream);
        });

        // Create and send offer
        const offer = await peerConnection.createOffer();
        await peerConnection.setLocalDescription(offer);

        // Send offer via signaling server
        await sendSignal('offer', offer);

    } catch (error) {
        console.error('Error initiating call:', error);
        alert('Không thể khởi tạo cuộc gọi. Vui lòng kiểm tra microphone/camera.');
        cleanupCall();
    }
}

/**
 * Handle incoming call
 */
function handleIncomingCall(data) {
    console.log('Incoming call:', data);
    
    currentCall = {
        id: data.call_id,
        caller_id: data.caller_id,
        caller_name: data.caller_name,
        caller_avatar: data.caller_avatar,
        type: data.type
    };

    showIncomingCallModal(currentCall);
}

/**
 * Answer incoming call
 */
async function answerCall() {
    try {
        console.log('Answering call:', currentCall);

        // Get user media
        const constraints = {
            audio: true,
            video: currentCall.type === 'video'
        };

        localStream = await navigator.mediaDevices.getUserMedia(constraints);
        console.log('Got local stream');

        // Hide incoming modal
        $('#incomingCallModal').hide();

        // Call API to answer
        await $.ajax({
            url: routeCallAnswer.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Show active call modal
        showActiveCallModal(currentCall);

        // Create peer connection
        await createPeerConnection();

        // Add local stream
        localStream.getTracks().forEach(track => {
            peerConnection.addTrack(track, localStream);
        });

    } catch (error) {
        console.error('Error answering call:', error);
        alert('Không thể trả lời cuộc gọi. Vui lòng kiểm tra microphone/camera.');
        await rejectCall();
    }
}

/**
 * Handle call answered (for caller)
 */
function handleCallAnswered(data) {
    console.log('Call answered:', data);
    
    // Hide outgoing modal, show active call modal
    $('#outgoingCallModal').hide();
    showActiveCallModal(currentCall);
}

/**
 * Reject incoming call
 */
async function rejectCall() {
    if (!currentCall) return;

    try {
        await $.ajax({
            url: routeCallReject.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#incomingCallModal').hide();
        cleanupCall();

    } catch (error) {
        console.error('Error rejecting call:', error);
    }
}

/**
 * Cancel outgoing call
 */
async function cancelCall() {
    if (!currentCall) return;

    try {
        await $.ajax({
            url: routeCallCancel.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#outgoingCallModal').hide();
        cleanupCall();

    } catch (error) {
        console.error('Error cancelling call:', error);
    }
}

/**
 * End active call
 */
async function endCall() {
    if (!currentCall) return;

    try {
        await $.ajax({
            url: routeCallEnd.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#activeCallModal').hide();
        cleanupCall();

    } catch (error) {
        console.error('Error ending call:', error);
    }
}

/**
 * Handle call ended (from other user)
 */
function handleCallEnded(data) {
    console.log('Call ended:', data);

    // Hide all modals
    $('#incomingCallModal').hide();
    $('#outgoingCallModal').hide();
    $('#activeCallModal').hide();

    // Show notification
    if (data.reason === 'rejected') {
        M.toast({html: 'Cuộc gọi bị từ chối', classes: 'red'});
    } else if (data.reason === 'cancelled') {
        M.toast({html: 'Cuộc gọi đã bị hủy', classes: 'orange'});
    } else if (data.reason === 'missed') {
        M.toast({html: 'Cuộc gọi nhỡ', classes: 'orange'});
    }

    cleanupCall();
}

/**
 * Create WebRTC Peer Connection
 */
async function createPeerConnection() {
    peerConnection = new RTCPeerConnection(iceServers);

    // Handle ICE candidates
    peerConnection.onicecandidate = event => {
        if (event.candidate) {
            console.log('New ICE candidate:', event.candidate);
            // Convert RTCIceCandidate to plain object to avoid "Illegal invocation" error
            const candidateData = {
                candidate: event.candidate.candidate,
                sdpMid: event.candidate.sdpMid,
                sdpMLineIndex: event.candidate.sdpMLineIndex
            };
            sendSignal('ice-candidate', candidateData);
        }
    };

    // Handle remote stream
    peerConnection.ontrack = event => {
        console.log('Got remote track:', event.track);
        
        if (!remoteStream) {
            remoteStream = new MediaStream();
        }
        
        remoteStream.addTrack(event.track);
        
        // Display remote stream
        const remoteVideo = document.getElementById('remoteVideo');
        if (remoteVideo) {
            remoteVideo.srcObject = remoteStream;
        }
    };

    // Display local stream
    const localVideo = document.getElementById('localVideo');
    if (localVideo && localStream) {
        localVideo.srcObject = localStream;
    }

    console.log('Peer connection created');
}

/**
 * Handle WebRTC signaling
 */
async function handleWebRTCSignal(data) {
    console.log('Received WebRTC signal:', data.signal_type);

    try {
        if (data.signal_type === 'offer') {
            // Receiver receives offer
            await peerConnection.setRemoteDescription(new RTCSessionDescription(data.signal_data));
            
            // Create answer
            const answer = await peerConnection.createAnswer();
            await peerConnection.setLocalDescription(answer);
            
            // Send answer back
            await sendSignal('answer', answer);

        } else if (data.signal_type === 'answer') {
            // Caller receives answer
            await peerConnection.setRemoteDescription(new RTCSessionDescription(data.signal_data));

        } else if (data.signal_type === 'ice-candidate') {
            // Add ICE candidate
            await peerConnection.addIceCandidate(new RTCIceCandidate(data.signal_data));
        }
    } catch (error) {
        console.error('Error handling WebRTC signal:', error);
    }
}

/**
 * Send WebRTC signal via Laravel Broadcasting
 */
async function sendSignal(signalType, signalData) {
    if (!currentCall) return;

    try {
        await $.ajax({
            url: routeCallSignal.replace(':callId', currentCall.id),
            type: 'POST',
            data: {
                signal_type: signalType,
                signal_data: signalData,
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });
    } catch (error) {
        console.error('Error sending signal:', error);
    }
}

/**
 * Toggle mute
 */
function toggleMute() {
    if (!localStream) return;

    const audioTracks = localStream.getAudioTracks();
    if (audioTracks.length === 0) return;

    isMuted = !isMuted;
    audioTracks[0].enabled = !isMuted;

    // Update button UI
    const muteBtn = $('#muteBtn');
    if (isMuted) {
        muteBtn.addClass('muted');
        muteBtn.find('i').text('mic_off');
    } else {
        muteBtn.removeClass('muted');
        muteBtn.find('i').text('mic');
    }
}

/**
 * Toggle video (for video calls)
 */
function toggleVideo() {
    if (!localStream) return;

    const videoTracks = localStream.getVideoTracks();
    if (videoTracks.length === 0) return;

    isVideoEnabled = !isVideoEnabled;
    videoTracks[0].enabled = isVideoEnabled;

    // Update button UI
    const videoBtn = $('#videoBtn');
    if (!isVideoEnabled) {
        videoBtn.addClass('video-off');
        videoBtn.find('i').text('videocam_off');
    } else {
        videoBtn.removeClass('video-off');
        videoBtn.find('i').text('videocam');
    }
}

/**
 * Show incoming call modal
 */
function showIncomingCallModal(call) {
    const avatarPath = call.caller_avatar.startsWith('uploads/') 
        ? '/' + call.caller_avatar 
        : '/storage/' + call.caller_avatar;

    $('#incomingCallerAvatar').attr('src', avatarPath);
    $('#incomingCallerName').text(call.caller_name);
    $('#incomingCallType').text(call.type === 'video' ? 'Video Call' : 'Voice Call');
    
    $('#incomingCallModal').show();
    $('.call-avatar-container').addClass('ringing');
}

/**
 * Show outgoing call modal
 */
function showOutgoingCallModal(call) {
    const receiver = call.receiver;
    const avatarPath = receiver.avatar.startsWith('uploads/') 
        ? '/' + receiver.avatar 
        : '/storage/' + receiver.avatar;

    $('#outgoingReceiverAvatar').attr('src', avatarPath);
    $('#outgoingReceiverName').text(receiver.name);
    $('#outgoingCallType').text('Ringing...');
    
    $('#outgoingCallModal').show();
}

/**
 * Show active call modal
 */
function showActiveCallModal(call) {
    const name = call.caller_name || call.receiver?.name;
    const avatar = call.caller_avatar || call.receiver?.avatar;
    
    $('#activeCallName').text(name);
    
    if (call.type === 'video') {
        $('#videoContainer').show();
        $('#audioCallAvatar').hide();
        $('#videoBtn').show();
    } else {
        $('#videoContainer').hide();
        $('#audioCallAvatar').show();
        $('#videoBtn').hide();
        
        const avatarPath = avatar.startsWith('uploads/') 
            ? '/' + avatar 
            : '/storage/' + avatar;
        $('#activeCallAvatar').attr('src', avatarPath);
    }
    
    $('#activeCallModal').show();
    
    // Start call timer
    startCallTimer();
}

/**
 * Start call timer
 */
function startCallTimer() {
    callStartTime = Date.now();
    
    callTimer = setInterval(() => {
        const elapsed = Math.floor((Date.now() - callStartTime) / 1000);
        const minutes = Math.floor(elapsed / 60);
        const seconds = elapsed % 60;
        
        const timeString = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        $('#activeCallTimer').text(timeString);
    }, 1000);
}

/**
 * Stop call timer
 */
function stopCallTimer() {
    if (callTimer) {
        clearInterval(callTimer);
        callTimer = null;
    }
}

/**
 * Cleanup call resources
 */
function cleanupCall() {
    console.log('Cleaning up call resources');

    // Stop timers
    stopCallTimer();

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

    // Reset states
    currentCall = null;
    isMuted = false;
    isVideoEnabled = true;

    // Clear video elements
    const localVideo = document.getElementById('localVideo');
    const remoteVideo = document.getElementById('remoteVideo');
    
    if (localVideo) localVideo.srcObject = null;
    if (remoteVideo) remoteVideo.srcObject = null;

    console.log('Cleanup complete');
}

