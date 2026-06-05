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
          <component :is="UserPlus" class="w-8 h-8 text-white" />
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Create Account</h1>
        <p class="text-slate-500">Register as a new manager</p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-4">
        <!-- Name Field: Text only, no numbers -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
          <div class="relative">
            <component :is="User" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
            <input 
              v-model="fullname" 
              type="text" 
              @input="validateName"
              class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/50 focus:bg-white outline-none transition-all duration-200"
              placeholder="John Doe"
              required
            >
          </div>
          <p v-if="nameError" class="text-red-500 text-xs mt-1">{{ nameError }}</p>
        </div>

        <!-- Username Field -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
          <div class="relative">
            <component :is="User" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
            <input 
              v-model="username" 
              type="text" 
              class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/50 focus:bg-white outline-none transition-all duration-200"
              placeholder="admin123"
              required
            >
          </div>
        </div>

        <!-- Phone Number Field: Numbers only, no alphabets -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Phone Number</label>
          <div class="relative">
            <component :is="Phone" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
            <input 
              v-model="phone" 
              type="text" 
              @input="validatePhone"
              class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/50 focus:bg-white outline-none transition-all duration-200"
              placeholder="0788123456"
              required
            >
          </div>
          <p v-if="phoneError" class="text-red-500 text-xs mt-1">{{ phoneError }}</p>
        </div>
        
        <!-- Password Field: At least 6 digits, numbers and alphabets -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
          <div class="relative">
            <component :is="KeyRound" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
            <input 
              v-model="password" 
              type="password" 
              @input="validatePassword"
              class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/50 focus:bg-white outline-none transition-all duration-200"
              placeholder="••••••••"
              required
            >
          </div>
          <p v-if="passwordError" class="text-red-500 text-xs mt-1">{{ passwordError }}</p>
        </div>

        <button 
          type="submit" 
          class="w-full bg-primary-600 text-white py-3.5 rounded-xl font-bold hover:bg-primary-700 active:scale-[0.98] transition-all duration-200 shadow-lg shadow-primary-200 disabled:opacity-50 disabled:pointer-events-none"
          :disabled="loading"
        >
          {{ loading ? 'Creating account...' : 'Create Account' }}
        </button>

        <p v-if="error" class="text-red-500 text-sm text-center bg-red-50 py-2 rounded-lg border border-red-100">
          {{ error }}
        </p>

        <p class="text-center text-sm text-slate-600 mt-4">
          Already have an account? 
          <router-link to="/login" class="text-primary-600 font-bold hover:underline">Sign In</router-link>
        </p>
      </form>

      <div class="mt-8 pt-8 border-t border-slate-100 text-center text-sm text-slate-400">
        &copy; 2026 EPMS Administrator Portal
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { UserPlus, User, KeyRound, Phone } from 'lucide-vue-next';
import api from '../services/api';

const fullname = ref('');
const username = ref('');
const phone = ref('');
const password = ref('');
const loading = ref(false);
const error = ref('');
const nameError = ref('');
const phoneError = ref('');
const passwordError = ref('');
const router = useRouter();

onMounted(() => {
  console.log('Register view mounted');
});

const validateName = () => {
  const nameRegex = /^[a-zA-Z\s]*$/;
  if (fullname.value && !nameRegex.test(fullname.value)) {
    nameError.value = 'Name should only contain letters and spaces.';
  } else {
    nameError.value = '';
  }
};

const validatePhone = () => {
  const phoneRegex = /^[0-9]*$/;
  if (phone.value && !phoneRegex.test(phone.value)) {
    phoneError.value = 'Phone number should only contain numbers.';
  } else if (phone.value && phone.value.length !== 10) {
    phoneError.value = 'Phone number must be exactly 10 digits.';
  } else {
    phoneError.value = '';
  }
};

const validatePassword = () => {
  if (!password.value) {
    passwordError.value = '';
    return;
  }
  const hasNumber = /\d/.test(password.value);
  const hasLetter = /[a-zA-Z]/.test(password.value);
  const isLongEnough = password.value.length >= 6;

  if (!isLongEnough) {
    passwordError.value = 'Password must be at least 6 characters long.';
  } else if (!hasNumber || !hasLetter) {
    passwordError.value = 'Password must contain both letters and numbers.';
  } else {
    passwordError.value = '';
  }
};

const handleRegister = async () => {
  // Final validation before submission
  if (!fullname.value) nameError.value = 'Full Name is required.';
  if (!username.value) error.value = 'Username is required.';
  if (!phone.value) {
    phoneError.value = 'Phone number is required.';
  } else if (phone.value.length !== 10) {
    phoneError.value = 'Phone number must be exactly 10 digits.';
  }
  
  const hasNumber = /\d/.test(password.value);
  const hasLetter = /[a-zA-Z]/.test(password.value);
  const isLongEnough = password.value.length >= 6;

  if (!isLongEnough) {
    passwordError.value = 'Password must be at least 6 characters long.';
  } else if (!hasNumber || !hasLetter) {
    passwordError.value = 'Password must contain both letters and numbers.';
  }

  if (nameError.value || phoneError.value || passwordError.value || !username.value) {
    return;
  }

  loading.value = true;
  error.value = '';
  try {
    await api.post('?route=register', {
      username: username.value,
      password: password.value,
      fullname: fullname.value,
      phone: phone.value
    });
    alert('Account created successfully! Please login.');
    router.push('/login');
  } catch (err) {
    error.value = err.response?.data?.message || 'Registration failed. Please try again.';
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
</style>
