<template>
  <header class="bg-white/80 backdrop-blur-md sticky top-0 z-10 border-b border-slate-200 h-20 flex items-center justify-between px-10">
    <div class="flex flex-col">
      <h2 class="text-xl font-bold text-slate-800 tracking-tight">{{ pageTitle }}</h2>
      <p class="text-xs text-slate-400 font-medium uppercase tracking-widest mt-0.5">Administrator Panel</p>
    </div>
    
    <div class="flex items-center space-x-6">
      <div class="flex flex-col text-right">
        <span class="text-sm font-bold text-slate-700">System Admin</span>
        <span class="text-[10px] text-green-500 font-bold uppercase tracking-tighter flex items-center justify-end">
          <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1 animate-pulse"></span>
          Online
        </span>
      </div>
      <div class="relative group cursor-pointer">
        <div class="w-11 h-11 bg-gradient-to-tr from-primary-600 to-blue-500 rounded-2xl flex items-center justify-center text-white font-bold shadow-lg shadow-primary-200 group-hover:scale-105 transition-transform duration-200 ring-4 ring-slate-50">
          <component :is="User" class="w-6 h-6" />
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { User } from 'lucide-vue-next';

const route = useRoute();
const pageTitle = computed(() => {
  if (route.name === 'Dashboard') return 'Overview';
  return route.name || 'Dashboard';
});
</script>
