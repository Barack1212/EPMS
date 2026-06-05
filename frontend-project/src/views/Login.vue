<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-50 relative overflow-hidden">
    <!-- Background Decoration -->
    <div class="absolute top-0 left-0 w-full h-full">
      <div class="absolute -top-24 -left-24 w-96 h-96 bg-primary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
      <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
    </div>

    <div class="bg-white p-10 rounded-2xl shadow-xl shadow-slate-200 w-full max-w-md relative z-10 border border-slate-100">
      <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600 rounded-2xl mb-4 shadow-lg shadow-primary-200">
          <component :is="Lock" class="w-8 h-8 text-white" />
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Welcome Back</h1>
        <p class="text-slate-500">Sign in to manage your payroll</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-6">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
          <div class="relative">
            <component :is="User" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
            <input 
              v-model="username" 
              type="text" 
              class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/50 focus:bg-white outline-none transition-all duration-200"
              placeholder="admin"
              required
            >
          </div>
        </div>
        
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
          <div class="relative">
            <component :is="KeyRound" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
            <input 
              v-model="password" 
              type="password" 
              class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/50 focus:bg-white outline-none transition-all duration-200"
              placeholder="••••••••"
              required
            >
          </div>
        </div>

        <button 
          type="submit" 
          class="w-full bg-primary-600 text-white py-3.5 rounded-xl font-bold hover:bg-primary-700 active:scale-[0.98] transition-all duration-200 shadow-lg shadow-primary-200 disabled:opacity-50 disabled:pointer-events-none"
          :disabled="loading"
        >
          {{ loading ? 'Signing in...' : 'Sign In' }}
        </button>

        <p v-if="error" class="text-red-500 text-sm text-center bg-red-50 py-2 rounded-lg border border-red-100 animate-shake">
          {{ error }}
        </p>
      </form>

      <p class="text-center text-sm text-slate-600 mt-8">
        Don't have an account? 
        <router-link to="/register" class="text-primary-600 font-bold hover:underline">Create Account</router-link>
      </p>

      <div class="mt-8 pt-8 border-t border-slate-100 text-center text-sm text-slate-400">
        &copy; 2026 EPMS Administrator Portal
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { Lock, User, KeyRound } from 'lucide-vue-next';
import api from '../services/api';

const username = ref('');
const password = ref('');
const loading = ref(false);
const error = ref('');
const router = useRouter();

const handleLogin = async () => {
  loading.value = true;
  error.value = '';
  try {
    await api.post('?route=login', {
      username: username.value,
      password: password.value
    });
    router.push('/');
  } catch (err) {
    error.value = err.response?.data?.message || 'Login failed. Please check your credentials.';
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-4px); }
  75% { transform: translateX(4px); }
}
.animate-shake {
  animation: shake 0.2s ease-in-out 0s 2;
}
</style>
