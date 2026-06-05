<template>
  <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div 
        v-for="stat in statCards" 
        :key="stat.title"
        class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-start justify-between group hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 cursor-default"
      >
        <div>
          <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wider mb-2">{{ stat.title }}</h3>
          <p class="text-4xl font-black text-slate-900 tabular-nums">{{ stat.value }}</p>
          <div class="mt-4 flex items-center text-xs font-bold" :class="stat.trendColor">
            <component :is="stat.trendIcon" class="w-4 h-4 mr-1" />
            {{ stat.trendText }}
          </div>
        </div>
        <div 
          class="w-16 h-16 rounded-2xl flex items-center justify-center transition-all duration-300 group-hover:scale-110"
          :class="stat.iconBg"
        >
          <component :is="stat.icon" class="w-8 h-8" :class="stat.iconColor" />
        </div>
      </div>
    </div>

    <div class="bg-white p-10 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden">
      <!-- Decorative element -->
      <div class="absolute top-0 right-0 w-64 h-64 bg-primary-50 rounded-full -mr-32 -mt-32 opacity-50"></div>
      
      <div class="relative z-10">
        <h2 class="text-3xl font-black text-slate-900 mb-4 tracking-tight">Welcome to EPMS</h2>
        <p class="text-slate-500 text-lg max-w-2xl leading-relaxed">
          The central hub for managing your organization's human resources and payroll operations. 
          Monitor team growth, department efficiency, and salary distributions from one unified dashboard.
        </p>
        
        <div class="mt-10 flex space-x-4">
          <router-link to="/employees" class="bg-primary-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200">
            Manage Employees
          </router-link>
          <router-link to="/reports" class="bg-slate-100 text-slate-700 px-6 py-3 rounded-xl font-bold hover:bg-slate-200 transition">
            View Reports
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Users, Building2, Banknote, TrendingUp, ArrowUpRight } from 'lucide-vue-next';
import api from '../services/api';

const stats = ref({
  employees: 0,
  departments: 0,
  salaries: 0
});

const statCards = computed(() => [
  {
    title: 'Total Employees',
    value: stats.value.employees,
    icon: Users,
    iconBg: 'bg-blue-50',
    iconColor: 'text-blue-600',
    trendIcon: TrendingUp,
    trendText: 'Live tracking',
    trendColor: 'text-blue-500'
  },
  {
    title: 'Departments',
    value: stats.value.departments,
    icon: Building2,
    iconBg: 'bg-green-50',
    iconColor: 'text-green-600',
    trendIcon: ArrowUpRight,
    trendText: 'Fully operational',
    trendColor: 'text-green-500'
  },
  {
    title: 'Salaries Issued',
    value: stats.value.salaries,
    icon: Banknote,
    iconBg: 'bg-purple-50',
    iconColor: 'text-purple-600',
    trendIcon: TrendingUp,
    trendText: 'Up to date',
    trendColor: 'text-purple-500'
  }
]);

const fetchStats = async () => {
  try {
    const [empRes, deptRes, salRes] = await Promise.all([
      api.get('?route=employees&action=count'),
      api.get('?route=departments'),
      api.get('?route=salaries')
    ]);
    stats.value.employees = empRes.data.count;
    stats.value.departments = deptRes.data.length;
    stats.value.salaries = salRes.data.length;
  } catch (error) {
    console.error('Error fetching stats', error);
  }
};

onMounted(fetchStats);
</script>
