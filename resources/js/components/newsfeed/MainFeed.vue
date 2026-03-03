<template>
  <div class="space-y-6">
    <!-- Post Composer -->
    <div class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark p-3 sm:p-4 shadow-sm">
      <div class="flex gap-3 sm:gap-4">
        <div 
          class="size-10 rounded-full shrink-0 bg-slate-200 dark:bg-slate-700 bg-cover bg-center" 
          :style="{ backgroundImage: `url('${userAvatar}')` }"
        ></div>
        <div class="flex-1 min-w-0">
          <textarea 
            v-model="postText"
            class="w-full bg-background-light dark:bg-background-dark border-none rounded-xl px-4 py-2.5 text-sm resize-none focus:ring-1 focus:ring-primary min-h-[44px]" 
            :placeholder="`Bạn đang nghĩ gì, ${user.name}?`"
            @keydown.enter.exact.prevent="handlePost"
          ></textarea>
          
          <!-- Image Preview -->
          <div v-if="selectedImages.length > 0" class="mt-3 grid grid-cols-4 gap-2">
            <div v-for="(image, index) in selectedImages" :key="index" class="relative">
              <img :src="image.preview" alt="Preview" class="w-full h-20 object-cover rounded-lg">
              <button 
                @click="removeImage(index)"
                class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 text-xs"
              >
                <span class="material-symbols-outlined text-sm">close</span>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between mt-3 pt-3 border-t border-border-light dark:border-border-dark">
            <div class="flex items-center gap-0.5 sm:gap-1">
              <label class="flex items-center gap-2 px-2 sm:px-3 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-green-500 text-[20px]">image</span>
                <span class="text-xs font-semibold hidden sm:inline">Ảnh</span>
                <input 
                  type="file" 
                  multiple 
                  accept="image/*" 
                  class="hidden" 
                  @change="handleImageSelect"
                  ref="imageInput"
                >
              </label>
              <select 
                v-model="visibility"
                class="px-2 sm:px-3 py-1.5 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark text-xs text-slate-600 dark:text-slate-400"
              >
                <option value="public">🌍 Công khai</option>
                <option value="followers">👥 Bạn bè</option>
                <option value="private">🔒 Riêng tư</option>
              </select>
            </div>
            <button 
              @click="handlePost"
              :disabled="!postText.trim() && selectedImages.length === 0"
              class="bg-primary hover:bg-primary/90 disabled:opacity-50 disabled:cursor-not-allowed text-white px-4 sm:px-6 py-1.5 rounded-lg text-sm font-semibold transition-all shadow-sm shrink-0 ml-2"
            >
              Đăng
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading && posts.length === 0" class="bg-white dark:bg-card-dark rounded-xl border border-border-light dark:border-border-dark p-8 text-center">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
      <p class="mt-4 text-slate-500">Đang tải bài viết...</p>
    </div>

    <!-- Feed Posts -->
    <div v-else class="space-y-6">
      <PostCard 
        v-for="post in posts"
        :key="post.id" 
        :post="post" 
        @like="handleLike"
      />
    </div>

    <!-- Load More Button -->
    <div v-if="!loading && posts.length > 0" class="text-center">
      <button 
        @click="loadMore"
        class="bg-white dark:bg-card-dark hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 px-6 py-2 rounded-lg border border-border-light dark:border-border-dark transition-colors"
      >
        Xem thêm
      </button>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue';
import PostCard from './PostCard.vue';
import axios from 'axios';

export default {
  name: 'MainFeed',
  components: {
    PostCard,
  },
  props: {
    user: {
      type: Object,
      required: true,
    },
    posts: {
      type: Array,
      default: () => [],
    },
    loading: {
      type: Boolean,
      default: false,
    },
  },
  emits: ['post-created', 'like', 'load-more'],
  setup(props, { emit }) {
    const postText = ref('');
    const selectedImages = ref([]);
    const visibility = ref('public');
    const imageInput = ref(null);

    const userAvatar = computed(() => {
      if (!props.user.avatar) return '/uploads/image/avatar_default.png';
      if (props.user.avatar === 'uploads/image/avatar_default.png') {
        return `/${props.user.avatar}`;
      }
      return `/storage/${props.user.avatar}`;
    });

    const handleImageSelect = (event) => {
      const files = Array.from(event.target.files);
      files.forEach(file => {
        if (file.type.startsWith('image/')) {
          const reader = new FileReader();
          reader.onload = (e) => {
            selectedImages.value.push({
              file,
              preview: e.target.result,
            });
          };
          reader.readAsDataURL(file);
        }
      });
    };

    const removeImage = (index) => {
      selectedImages.value.splice(index, 1);
    };

    const handlePost = async () => {
      if (!postText.value.trim() && selectedImages.value.length === 0) return;

      try {
        const formData = new FormData();
        formData.append('content', postText.value);
        formData.append('visibility', visibility.value);
        
        selectedImages.value.forEach((img, index) => {
          formData.append(`images[${index}]`, img.file);
        });

        const response = await axios.post('/posts', formData, {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
        });

        emit('post-created', response.data.post);
        postText.value = '';
        selectedImages.value = [];
        if (imageInput.value) {
          imageInput.value.value = '';
        }
      } catch (error) {
        console.error('Error creating post:', error);
        alert('Có lỗi xảy ra khi đăng bài viết');
      }
    };

    const handleLike = (postId) => {
      emit('like', postId);
    };

    const loadMore = () => {
      emit('load-more');
    };

    return {
      postText,
      selectedImages,
      visibility,
      imageInput,
      userAvatar,
      handleImageSelect,
      removeImage,
      handlePost,
      handleLike,
      loadMore,
    };
  },
};
</script>