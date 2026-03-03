<template>
  <aside class="hidden xl:block w-[320px] fixed right-[max(0px,calc((100%-1440px)/2))] top-14 bottom-0 p-4 overflow-y-auto">
    <!-- Suggested Friends -->
    <div class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark p-4 shadow-sm mb-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-bold">Người bạn có thể biết</h3>
        <a class="text-xs font-semibold text-primary hover:underline" href="#">Xem tất cả</a>
      </div>
      <div v-if="suggestedFriends.length > 0" class="space-y-4">
        <div 
          v-for="friend in suggestedFriends" 
          :key="friend.id"
          class="flex items-center justify-between"
        >
          <div class="flex items-center gap-3">
            <div 
              class="size-10 rounded-full bg-slate-200 dark:bg-slate-700 bg-cover bg-center" 
              :style="{ backgroundImage: `url('${getAvatarUrl(friend.avatar)}')` }"
            ></div>
            <div>
              <h4 class="text-[13px] font-semibold leading-tight">{{ friend.name }}</h4>
              <p class="text-[11px] text-slate-500">{{ friend.mutual_friends || 0 }} bạn chung</p>
            </div>
          </div>
          <button class="p-1.5 rounded-lg bg-primary/10 text-primary hover:bg-primary hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
          </button>
        </div>
      </div>
      <div v-else class="text-center py-4 text-slate-500 text-sm">
        <span class="material-symbols-outlined text-4xl mb-2 block">people_outline</span>
        <p>Chưa có gợi ý</p>
      </div>
    </div>

    <!-- Trending Topics -->
    <div class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark p-4 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-bold">Xu hướng</h3>
        <button class="p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400">
          <span class="material-symbols-outlined text-[20px]">settings</span>
        </button>
      </div>
      <div v-if="trendingTopics.length > 0" class="space-y-5">
        <div 
          v-for="topic in trendingTopics" 
          :key="topic.id"
          class="cursor-pointer group"
        >
          <p class="text-[11px] text-slate-500 mb-0.5">{{ topic.category }} • Trending</p>
          <h4 class="text-[13px] font-bold group-hover:text-primary transition-colors">{{ topic.title }}</h4>
          <p class="text-[11px] text-slate-500">{{ topic.posts_count }} bài viết</p>
        </div>
      </div>
      <div v-else class="text-center py-4 text-slate-500 text-sm">
        <span class="material-symbols-outlined text-4xl mb-2 block">trending_up</span>
        <p>Chưa có xu hướng</p>
      </div>
      <button class="w-full mt-6 text-xs font-semibold text-primary hover:bg-primary/5 py-2 rounded-lg transition-colors">Xem thêm</button>
    </div>

    <!-- Footer -->
    <div class="mt-6 px-4 flex flex-wrap gap-x-3 gap-y-1">
      <a class="text-[11px] text-slate-400 hover:underline" href="#">Quyền riêng tư</a>
      <a class="text-[11px] text-slate-400 hover:underline" href="#">Điều khoản</a>
      <a class="text-[11px] text-slate-400 hover:underline" href="#">Cookies</a>
      <a class="text-[11px] text-slate-400 hover:underline" href="#">Thêm</a>
      <p class="text-[11px] text-slate-400 w-full mt-2">© {{ new Date().getFullYear() }} Chat Mini Zone</p>
    </div>
  </aside>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
  name: 'RightSidebar',
  setup() {
    const suggestedFriends = ref([]);
    const trendingTopics = ref([]);

    const getAvatarUrl = (avatar) => {
      if (!avatar) return '/uploads/image/avatar_default.png';
      if (avatar === 'uploads/image/avatar_default.png') {
        return `/${avatar}`;
      }
      return `/storage/${avatar}`;
    };

    // Load suggested friends (có thể tạo API endpoint mới)
    const loadSuggestedFriends = async () => {
      try {
        // TODO: Tạo API endpoint cho suggested friends
        // const response = await axios.get('/users/suggested-friends');
        // suggestedFriends.value = response.data;
      } catch (error) {
        console.error('Error loading suggested friends:', error);
      }
    };

    // Load trending topics (có thể tạo API endpoint mới)
    const loadTrendingTopics = async () => {
      try {
        // TODO: Tạo API endpoint cho trending topics
        // const response = await axios.get('/posts/trending');
        // trendingTopics.value = response.data;
      } catch (error) {
        console.error('Error loading trending topics:', error);
      }
    };

    onMounted(() => {
      loadSuggestedFriends();
      loadTrendingTopics();
    });

    return {
      suggestedFriends,
      trendingTopics,
      getAvatarUrl,
    };
  },
};
</script>