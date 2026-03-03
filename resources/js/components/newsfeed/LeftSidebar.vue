<template>
  <aside class="hidden lg:block w-[280px] fixed left-[max(0px,calc((100%-1440px)/2))] top-14 bottom-0 p-4 overflow-y-auto">
    <!-- User Profile Card -->
    <div class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark p-4 mb-4 shadow-sm">
      <div class="text-center">
        <div 
          class="size-20 rounded-full mx-auto mb-3 bg-slate-200 dark:bg-slate-700 bg-cover bg-center ring-2 ring-primary/20" 
          :style="{ backgroundImage: `url('${userAvatar}')` }"
        ></div>
        <h6 class="font-bold text-sm">{{ user.name }}</h6>
        <p class="text-xs text-slate-500 mt-1">{{ user.user_id }}</p>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="space-y-1">
      <a
        :href="routeNewsfeed"
        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-medium bg-primary/10 text-primary font-bold"
      >
        <span class="material-symbols-outlined">home</span>
        <span>Trang chủ</span>
      </a>
      <a
        :href="routeProfile"
        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-medium text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-card-dark"
      >
        <span class="material-symbols-outlined">person</span>
        <span>Trang cá nhân</span>
      </a>
      <a
        :href="routeChat"
        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-medium text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-card-dark"
      >
        <span class="material-symbols-outlined">forum</span>
        <span>Tin nhắn</span>
      </a>
      <a
        :href="routeNotifications"
        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-medium text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-card-dark"
      >
        <span class="material-symbols-outlined">notifications</span>
        <span>Thông báo</span>
      </a>
    </nav>

    <!-- Quick Actions -->
    <div class="mt-8 px-4">
      <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Thao tác nhanh</h3>
      <div class="space-y-2">
        <a 
          :href="routeProfile"
          class="flex items-center gap-3 group cursor-pointer p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"
        >
          <div class="size-8 rounded-lg bg-primary flex items-center justify-center text-white font-bold text-xs shadow-sm">
            <span class="material-symbols-outlined text-sm">edit</span>
          </div>
          <span class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-primary transition-colors">Chỉnh sửa hồ sơ</span>
        </a>
        <a 
          :href="routeChat"
          class="flex items-center gap-3 group cursor-pointer p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"
        >
          <div class="size-8 rounded-lg bg-emerald-500 flex items-center justify-center text-white font-bold text-xs shadow-sm">
            <span class="material-symbols-outlined text-sm">chat</span>
          </div>
          <span class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-primary transition-colors">Nhắn tin</span>
        </a>
      </div>
    </div>
  </aside>
</template>

<script>
import { computed } from 'vue';

export default {
  name: 'LeftSidebar',
  props: {
    user: {
      type: Object,
      required: true,
    },
  },
  setup(props) {
    const routeNewsfeed = window.routeNewsfeed || '/posts/newsfeed';
    const routeProfile = window.routeProfile || '/users/profile';
    const routeChat = window.routeChat || '/users/chat';
    const routeNotifications = window.routeNotifications || '/notifications';

    const userAvatar = computed(() => {
      if (!props.user.avatar) return '/uploads/image/avatar_default.png';
      if (props.user.avatar === 'uploads/image/avatar_default.png') {
        return `/${props.user.avatar}`;
      }
      return `/storage/${props.user.avatar}`;
    });

    return {
      routeNewsfeed,
      routeProfile,
      routeChat,
      routeNotifications,
      userAvatar,
    };
  },
};
</script>