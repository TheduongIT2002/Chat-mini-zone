/**
 * WebRTC Permission & Device Testing Utility
 * Sử dụng để debug lỗi microphone/camera
 */

class WebRTCTester {
    constructor() {
        this.results = {
            https: false,
            microphone: false,
            camera: false,
            micDevices: [],
            cameraDevices: [],
            errors: []
        };
    }

    /**
     * Kiểm tra HTTPS
     */
    checkHTTPS() {
        const isSecure = window.location.protocol === 'https:' || 
                        window.location.hostname === 'localhost' || 
                        window.location.hostname === '127.0.0.1';
        
        this.results.https = isSecure;
        
        if (!isSecure) {
            this.results.errors.push({
                type: 'security',
                message: '⚠️ Không sử dụng HTTPS! WebRTC có thể bị chặn.',
                solution: 'Sử dụng HTTPS hoặc localhost/127.0.0.1'
            });
        }
        
        return isSecure;
    }

    /**
     * Liệt kê tất cả devices
     */
    async listDevices() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            
            this.results.micDevices = devices.filter(d => d.kind === 'audioinput');
            this.results.cameraDevices = devices.filter(d => d.kind === 'videoinput');
            
            console.log('🎤 Microphones found:', this.results.micDevices.length);
            this.results.micDevices.forEach((d, i) => {
                console.log(`  ${i + 1}. ${d.label || 'Unknown Device'} (${d.deviceId})`);
            });
            
            console.log('🎥 Cameras found:', this.results.cameraDevices.length);
            this.results.cameraDevices.forEach((d, i) => {
                console.log(`  ${i + 1}. ${d.label || 'Unknown Device'} (${d.deviceId})`);
            });
            
            if (this.results.micDevices.length === 0) {
                this.results.errors.push({
                    type: 'device',
                    message: '❌ Không tìm thấy microphone!',
                    solution: 'Kiểm tra thiết bị có kết nối không'
                });
            }
            
            return devices;
        } catch (error) {
            this.results.errors.push({
                type: 'enumerate',
                message: `❌ Lỗi liệt kê thiết bị: ${error.message}`,
                solution: 'Browser có thể chặn quyền truy cập'
            });
            throw error;
        }
    }

    /**
     * Test microphone
     */
    async testMicrophone() {
        try {
            console.log('🎤 Testing microphone...');
            
            const stream = await navigator.mediaDevices.getUserMedia({ 
                audio: true, 
                video: false 
            });
            
            console.log('✅ Microphone OK!');
            console.log('   Tracks:', stream.getAudioTracks().length);
            
            stream.getAudioTracks().forEach((track, i) => {
                console.log(`   Track ${i + 1}:`, {
                    label: track.label,
                    enabled: track.enabled,
                    muted: track.muted,
                    readyState: track.readyState
                });
            });
            
            this.results.microphone = true;
            
            // Stop stream
            stream.getTracks().forEach(track => track.stop());
            
            return true;
        } catch (error) {
            console.error('❌ Microphone Error:', error);
            this.results.microphone = false;
            
            this.results.errors.push({
                type: error.name,
                message: this.getErrorMessage(error, 'microphone'),
                solution: this.getErrorSolution(error)
            });
            
            return false;
        }
    }

    /**
     * Test camera
     */
    async testCamera() {
        try {
            console.log('🎥 Testing camera...');
            
            const stream = await navigator.mediaDevices.getUserMedia({ 
                audio: false, 
                video: true 
            });
            
            console.log('✅ Camera OK!');
            console.log('   Tracks:', stream.getVideoTracks().length);
            
            stream.getVideoTracks().forEach((track, i) => {
                console.log(`   Track ${i + 1}:`, {
                    label: track.label,
                    enabled: track.enabled,
                    muted: track.muted,
                    readyState: track.readyState,
                    width: track.getSettings().width,
                    height: track.getSettings().height
                });
            });
            
            this.results.camera = true;
            
            // Stop stream
            stream.getTracks().forEach(track => track.stop());
            
            return true;
        } catch (error) {
            console.error('❌ Camera Error:', error);
            this.results.camera = false;
            
            this.results.errors.push({
                type: error.name,
                message: this.getErrorMessage(error, 'camera'),
                solution: this.getErrorSolution(error)
            });
            
            return false;
        }
    }

    /**
     * Test cả audio + video
     */
    async testAudioVideo() {
        try {
            console.log('🎤🎥 Testing audio + video...');
            
            const stream = await navigator.mediaDevices.getUserMedia({ 
                audio: true, 
                video: true 
            });
            
            console.log('✅ Audio + Video OK!');
            console.log('   Audio tracks:', stream.getAudioTracks().length);
            console.log('   Video tracks:', stream.getVideoTracks().length);
            
            // Stop stream
            stream.getTracks().forEach(track => track.stop());
            
            return true;
        } catch (error) {
            console.error('❌ Audio + Video Error:', error);
            
            this.results.errors.push({
                type: error.name,
                message: this.getErrorMessage(error, 'audio + video'),
                solution: this.getErrorSolution(error)
            });
            
            return false;
        }
    }

    /**
     * Get human-readable error message
     */
    getErrorMessage(error, deviceType) {
        const messages = {
            'NotAllowedError': `❌ Quyền truy cập ${deviceType} bị từ chối!`,
            'NotFoundError': `❌ Không tìm thấy ${deviceType}!`,
            'NotReadableError': `❌ ${deviceType} đang được sử dụng bởi ứng dụng khác!`,
            'OverconstrainedError': `❌ Thiết bị không hỗ trợ cấu hình yêu cầu!`,
            'SecurityError': `❌ Lỗi bảo mật! Cần HTTPS hoặc localhost.`,
            'TypeError': `❌ Lỗi cấu hình!`,
            'AbortError': `❌ Yêu cầu bị hủy!`
        };
        
        return messages[error.name] || `❌ Lỗi: ${error.message}`;
    }

    /**
     * Get solution for error
     */
    getErrorSolution(error) {
        const solutions = {
            'NotAllowedError': 'Click vào biểu tượng khóa 🔒 bên trái URL → Cho phép microphone/camera',
            'NotFoundError': 'Kiểm tra thiết bị có kết nối không. Kiểm tra trong System Settings.',
            'NotReadableError': 'Đóng các ứng dụng khác đang dùng mic/camera (Zoom, Teams, Skype, v.v.)',
            'SecurityError': 'Sử dụng HTTPS hoặc truy cập qua localhost/127.0.0.1',
            'OverconstrainedError': 'Thiết bị không đủ khả năng. Thử giảm độ phân giải.'
        };
        
        return solutions[error.name] || 'Kiểm tra console để biết thêm chi tiết.';
    }

    /**
     * Check browser permissions API
     */
    async checkPermissions() {
        if (!navigator.permissions) {
            console.log('⚠️ Permissions API không được hỗ trợ');
            return;
        }

        try {
            const micPermission = await navigator.permissions.query({ name: 'microphone' });
            console.log('🎤 Microphone permission:', micPermission.state);
            
            const cameraPermission = await navigator.permissions.query({ name: 'camera' });
            console.log('🎥 Camera permission:', cameraPermission.state);
            
            if (micPermission.state === 'denied') {
                this.results.errors.push({
                    type: 'permission',
                    message: '❌ Quyền microphone bị từ chối!',
                    solution: 'Vào Settings trình duyệt để reset permission'
                });
            }
            
            if (cameraPermission.state === 'denied') {
                this.results.errors.push({
                    type: 'permission',
                    message: '❌ Quyền camera bị từ chối!',
                    solution: 'Vào Settings trình duyệt để reset permission'
                });
            }
        } catch (error) {
            console.log('⚠️ Không thể kiểm tra permissions:', error.message);
        }
    }

    /**
     * Chạy tất cả tests
     */
    async runAllTests() {
        console.log('🧪 ========================================');
        console.log('🧪 WebRTC Device & Permission Test');
        console.log('🧪 ========================================\n');
        
        // 1. Check HTTPS
        console.log('1️⃣ Checking HTTPS...');
        this.checkHTTPS();
        console.log(`   ${this.results.https ? '✅' : '❌'} HTTPS/Localhost: ${this.results.https ? 'OK' : 'NOT SECURE'}\n`);
        
        // 2. Check permissions
        console.log('2️⃣ Checking permissions...');
        await this.checkPermissions();
        console.log('');
        
        // 3. List devices
        console.log('3️⃣ Listing devices...');
        await this.listDevices();
        console.log('');
        
        // 4. Test microphone
        console.log('4️⃣ Testing microphone...');
        await this.testMicrophone();
        console.log('');
        
        // 5. Test camera (optional)
        console.log('5️⃣ Testing camera...');
        await this.testCamera();
        console.log('');
        
        // 6. Test audio + video
        console.log('6️⃣ Testing audio + video together...');
        await this.testAudioVideo();
        console.log('');
        
        // Print summary
        this.printSummary();
        
        return this.results;
    }

    /**
     * Print summary
     */
    printSummary() {
        console.log('📊 ========================================');
        console.log('📊 SUMMARY');
        console.log('📊 ========================================\n');
        
        console.log('✅ HTTPS/Localhost:', this.results.https ? 'OK' : '❌ FAILED');
        console.log('✅ Microphone:', this.results.microphone ? 'OK' : '❌ FAILED');
        console.log('✅ Camera:', this.results.camera ? 'OK' : '❌ FAILED');
        console.log('📱 Mic Devices:', this.results.micDevices.length);
        console.log('📹 Camera Devices:', this.results.cameraDevices.length);
        console.log('❌ Errors:', this.results.errors.length);
        
        if (this.results.errors.length > 0) {
            console.log('\n🔴 ========================================');
            console.log('🔴 ERRORS & SOLUTIONS');
            console.log('🔴 ========================================\n');
            
            this.results.errors.forEach((error, i) => {
                console.log(`${i + 1}. ${error.message}`);
                console.log(`   💡 Solution: ${error.solution}\n`);
            });
        } else {
            console.log('\n✅ ========================================');
            console.log('✅ ALL TESTS PASSED!');
            console.log('✅ ========================================');
        }
        
        console.log('\n📚 Để xem chi tiết, check object: tester.results');
    }
}

// Export cho global scope
window.WebRTCTester = WebRTCTester;

// Auto-create instance
const tester = new WebRTCTester();
window.webrtcTester = tester;

console.log('🔧 WebRTC Tester loaded!');
console.log('📝 Usage:');
console.log('   webrtcTester.runAllTests()          - Chạy tất cả tests');
console.log('   webrtcTester.testMicrophone()       - Test microphone');
console.log('   webrtcTester.testCamera()           - Test camera');
console.log('   webrtcTester.listDevices()          - Liệt kê devices');
console.log('   webrtcTester.checkPermissions()     - Kiểm tra permissions');
console.log('');

