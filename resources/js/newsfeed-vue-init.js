/**
 * Khởi tạo Vue.js cho màn hình Newsfeed
 * File này sẽ được import trong Blade template khi cần sử dụng Vue
 */

import { createApp } from 'vue';
import NewsfeedApp from './components/newsfeed/NewsfeedApp.vue';

// Hàm khởi tạo Vue app cho newsfeed
function initNewsfeedVue() {
  // Tìm element có id="newsfeed-vue-app" trong DOM
  const newsfeedElement = document.getElementById('newsfeed-vue-app');
  
  if (newsfeedElement) {
    // Lấy thông tin user từ meta tags hoặc window
    const userData = {
      id: document.querySelector('meta[name="user-id"]')?.content || window.currentUser?.id,
      name: document.querySelector('meta[name="user-name"]')?.content || window.currentUser?.name || '',
      avatar: document.querySelector('meta[name="user-avatar"]')?.content || window.currentUser?.avatar || '',
      user_id: document.querySelector('meta[name="user-user-id"]')?.content || window.currentUser?.user_id || '',
    };

    // Set routes vào window để components có thể sử dụng
    window.routeNewsfeed = window.routeNewsfeed || '/posts/newsfeed';
    window.routeProfile = window.routeProfile || '/users/profile';
    window.routeChat = window.routeChat || '/users/chat';
    window.routeNotifications = window.routeNotifications || '/notifications';
    window.routeHome = window.routeHome || '/';

    // Tạo và mount Vue app
    const app = createApp(NewsfeedApp, {
      initialUser: userData,
    });
    app.mount('#newsfeed-vue-app');
    console.log('✅ Vue Newsfeed App đã được khởi tạo!');
    return app;
  } else {
    console.warn('⚠️ Không tìm thấy element #newsfeed-vue-app trong DOM');
    return null;
  }
}

// Tự động khởi tạo khi DOM ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initNewsfeedVue);
} else {
  // DOM đã sẵn sàng
  initNewsfeedVue();
}

// Export để có thể gọi thủ công nếu cần
export default initNewsfeedVue;