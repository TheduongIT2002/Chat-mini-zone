<template>
  <div class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm overflow-hidden animate-in fade-in slide-in-from-bottom-2 duration-300">
    <div class="p-4 flex items-center justify-between">
      <div class="flex items-center gap-3 min-w-0">
        <div 
          class="size-10 rounded-full shrink-0 bg-slate-200 dark:bg-slate-700 bg-cover bg-center ring-1 ring-slate-100 dark:ring-slate-800" 
          :style="{ backgroundImage: `url('${postAuthorAvatar}')` }"
        ></div>
        <div class="min-w-0">
          <h4 class="text-sm font-bold hover:underline cursor-pointer truncate">{{ post.author.name }}</h4>
          <p class="text-[12px] text-slate-500 flex items-center gap-1">
            <span>{{ formatTime(post.created_at) }}</span> • 
            <span class="material-symbols-outlined text-[14px]">
              {{ post.visibility === 'public' ? 'public' : 'group' }}
            </span>
          </p>
        </div>
      </div>
      <button class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 transition-colors shrink-0">
        <span class="material-symbols-outlined">more_horiz</span>
      </button>
    </div>

    <div class="px-4 pb-3">
      <p :class="['text-sm leading-relaxed', post.content && post.content.length < 50 && !post.images?.length ? 'text-lg italic font-medium py-4' : '']">
        {{ post.content }}
      </p>
    </div>

    <!-- Images -->
    <div v-if="post.images && post.images.length > 0" class="w-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
      <div v-if="post.images.length === 1" class="w-full">
        <img 
          :src="getImageUrl(post.images[0])" 
          alt="Post content" 
          class="w-full h-auto object-cover hover:scale-105 transition-transform duration-700 cursor-pointer"
          @click="openImageGallery(0)"
        />
      </div>
      <div v-else class="grid grid-cols-2 gap-1">
        <img 
          v-for="(image, index) in post.images.slice(0, 4)" 
          :key="index"
          :src="getImageUrl(image)" 
          alt="Post content" 
          class="w-full h-48 object-cover hover:scale-105 transition-transform duration-700 cursor-pointer"
          @click="openImageGallery(index)"
        />
      </div>
    </div>

    <!-- Stats -->
    <div class="p-3 border-b border-border-light dark:border-border-dark flex items-center justify-between px-4">
      <div class="flex items-center -space-x-1">
        <div v-if="post.likes_count > 0" class="size-5 rounded-full bg-primary flex items-center justify-center border-2 border-white dark:border-card-dark">
          <span class="material-symbols-outlined text-[10px] text-white">thumb_up</span>
        </div>
        <span v-if="post.likes_count > 0" class="pl-2 text-[13px] text-slate-500 font-medium">
          {{ post.likes_count }} {{ post.likes_count === 1 ? 'lượt thích' : 'lượt thích' }}
        </span>
        <span v-else class="text-[13px] text-slate-500">Chưa có lượt thích</span>
      </div>
      <div class="text-[13px] text-slate-500 hover:underline cursor-pointer">
        {{ post.comments_count || 0 }} bình luận • {{ post.shares_count || 0 }} chia sẻ
      </div>
    </div>

    <!-- Actions -->
    <div class="flex p-1">
      <button 
        @click="handleLike"
        :class="[
          'flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold text-sm transition-all',
          post.is_liked ? 'text-primary' : 'text-slate-600 dark:text-slate-400'
        ]"
      >
        <span 
          class="material-symbols-outlined" 
          :style="post.is_liked ? { fontVariationSettings: '\'FILL\' 1' } : {}"
        >
          thumb_up
        </span>
        <span class="hidden sm:inline">Thích</span>
      </button>
      <button class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold text-sm transition-colors">
        <span class="material-symbols-outlined">chat_bubble</span>
        <span class="hidden sm:inline">Bình luận</span>
      </button>
      <button class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold text-sm transition-colors">
        <span class="material-symbols-outlined">share</span>
        <span class="hidden sm:inline">Chia sẻ</span>
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PostCard',
  props: {
    post: {
      type: Object,
      required: true,
    },
  },
  emits: ['like'],
  setup(props, { emit }) {
    const postAuthorAvatar = () => {
      const avatar = props.post.author?.avatar || props.post.user?.avatar;
      if (!avatar) return '/uploads/image/avatar_default.png';
      if (avatar === 'uploads/image/avatar_default.png') {
        return `/${avatar}`;
      }
      return `/storage/${avatar}`;
    };

    const getImageUrl = (imagePath) => {
      if (!imagePath) return '';
      if (imagePath.startsWith('http')) return imagePath;
      if (imagePath.startsWith('/')) return imagePath;
      return `/storage/${imagePath}`;
    };

    const formatTime = (dateString) => {
      if (!dateString) return '';
      const date = new Date(dateString);
      const now = new Date();
      const diffMs = now - date;
      const diffMins = Math.floor(diffMs / 60000);
      const diffHours = Math.floor(diffMs / 3600000);
      const diffDays = Math.floor(diffMs / 86400000);

      if (diffMins < 1) return 'Vừa xong';
      if (diffMins < 60) return `${diffMins} phút trước`;
      if (diffHours < 24) return `${diffHours} giờ trước`;
      if (diffDays < 7) return `${diffDays} ngày trước`;
      
      return date.toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' });
    };

    const handleLike = () => {
      emit('like', props.post.id);
    };

    const openImageGallery = (index) => {
      // TODO: Implement image gallery modal
      console.log('Open image gallery:', index);
    };

    return {
      postAuthorAvatar: postAuthorAvatar(),
      getImageUrl,
      formatTime,
      handleLike,
      openImageGallery,
    };
  },
};
</script>