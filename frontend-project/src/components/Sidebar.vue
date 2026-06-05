<template>
  <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen flex flex-col shadow-xl z-20">
    <div class="p-8 flex items-center space-x-3 border-b border-slate-800/50">
      <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center shadow-lg shadow-primary-900/20">
        <component :is="LayoutDashboard" class="w-6 h-6 text-white" />
      </div>
      <span class="text-xl font-bold text-white tracking-tight">EPMS</span>
    </div>

    <nav class="flex-1 p-4 mt-4 space-y-1">
      <router-link 
        v-for="item in menuItems" 
        :key="item.path"
        :to="item.path" 
        class="flex items-center space-x-3 p-3.5 rounded-xl transition-all duration-200 group relative"
        :class="[
          $route.path === item.path 
            ? 'bg-primary-600/10 text-primary-400 font-semibold' 
            : 'hover:bg-slate-800 hover:text-white'
        ]"
      >
        <component 
          :is="item.icon" 
          class="w-5 h-5 transition-colors"
          :class="$route.path === item.path ? 'text-primary-500' : 'text-slate-500 group-hover:text-slate-300'" 
        />
        <span>{{ item.name }}</span>
        
        <!-- Active Indicator Bar -->
        <div 
          v-if="$route.path === item.path"
          class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary-500 rounded-r-full"
        ></div>
      </router-link>
    </nav>

    <div class="p-4 border-t border-slate-800/50 bg-slate-900/50">
      <button 
        @click="logout" 
        class="flex items-center space-x-3 w-full p-3.5 rounded-xl text-slate-400 hover:bg-red-500/10 hover:text-red-400 transition-all duration-200"
      >
        <component :is="LogOut" class="w-5 h-5" />
        <span class="font-medium">Logout</span>
      </button>
    </div>
  </aside>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { 
  LayoutDashboard, 
  Users, 
  Building2, 
  Banknote, 
  FileText, 
  LogOut 
} from 'lucide-vue-next';
import api from '../services/api';

const router = useRouter();

const menuItems = [
  { name: 'Dashboard', path: '/', icon: LayoutDashboard },
  { name: 'Employees', path: '/employees', icon: Users },
  { name: 'Departments', path: '/departments', icon: Building2 },
  { name: 'Salaries', path: '/salaries', icon: Banknote },
  { name: 'Reports', path: '/reports', icon: FileText },
];

const logout = async () => {
  try {
    await api.post('?route=logout');
    router.push('/login');
  } catch (error) {
    console.error('Logout failed', error);
  }
};
</script>
