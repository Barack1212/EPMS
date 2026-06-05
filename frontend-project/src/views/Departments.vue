<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
      <div class="flex items-center space-x-3">
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
          <component :is="Building2" class="w-6 h-6 text-green-600" />
        </div>
        <div>
          <h2 class="text-2xl font-black text-slate-800 tracking-tight">Departments</h2>
          <p class="text-sm text-slate-500 font-medium">Configure organizational units and base pay</p>
        </div>
      </div>
      <button @click="openAddModal" class="bg-primary-600 text-white px-5 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200 flex items-center space-x-2">
        <component :is="Plus" class="w-5 h-5" />
        <span>Add Department</span>
      </button>
    </div>

    <div class="table-container">
      <table class="min-w-full divide-y divide-slate-200">
        <thead>
          <tr>
            <th class="th-custom">Dept Code</th>
            <th class="th-custom">Department Name</th>
            <th class="th-custom text-right">Base Gross Salary</th>
            <th class="th-custom text-right">Standard Deduction</th>
            <th class="th-custom text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-100">
          <tr v-for="dept in departments" :key="dept.departmentCode" class="hover:bg-slate-50/80 transition-colors group">
            <td class="td-custom">
              <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md font-bold text-xs uppercase tracking-wider">
                {{ dept.departmentCode }}
              </span>
            </td>
            <td class="td-custom font-bold text-slate-800">{{ dept.departmentName }}</td>
            <td class="td-custom text-right font-bold text-slate-900 tabular-nums">
              {{ Number(dept.grossSalary).toLocaleString() }} <span class="text-[10px] text-slate-400">RWF</span>
            </td>
            <td class="td-custom text-right font-bold text-red-500 tabular-nums">
              -{{ Number(dept.totalDeduction).toLocaleString() }} <span class="text-[10px] text-slate-400">RWF</span>
            </td>
            <td class="td-custom text-right">
              <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button @click="handleEdit(dept)" class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-all">
                  <component :is="Pencil" class="w-4 h-4" />
                </button>
                <button @click="handleDelete(dept.departmentCode)" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                  <component :is="Trash2" class="w-4 h-4" />
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm animate-in fade-in duration-200">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-md overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-200">
        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ isEditing ? 'Edit Department' : 'Create Department' }}</h3>
          <button @click="showModal = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition">
            <component :is="X" class="w-6 h-6" />
          </button>
        </div>
        <form @submit.prevent="handleSubmit" class="p-8 space-y-5">
          <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700">Department Code</label>
            <input v-model="form.departmentCode" type="text" class="input-field" placeholder="ADMS" required :disabled="isEditing">
          </div>
          <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700">Department Name</label>
            <input v-model="form.departmentName" type="text" @input="validateDeptName" class="input-field" placeholder="Administration" required>
            <p v-if="errors.departmentName" class="text-red-500 text-xs mt-1">{{ errors.departmentName }}</p>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Gross Salary</label>
              <input v-model.number="form.grossSalary" type="number" @input="validateSalaries" class="input-field" placeholder="600000" required>
              <p v-if="errors.grossSalary" class="text-red-500 text-xs mt-1">{{ errors.grossSalary }}</p>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Standard Deduction</label>
              <input v-model.number="form.totalDeduction" type="number" @input="validateSalaries" class="input-field" placeholder="70000" required>
              <p v-if="errors.totalDeduction" class="text-red-500 text-xs mt-1">{{ errors.totalDeduction }}</p>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-6 border-t border-slate-100">
            <button type="button" @click="showModal = false" class="px-6 py-3 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition">
              Cancel
            </button>
            <button type="submit" class="bg-primary-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200 disabled:opacity-50" :disabled="loading || isFormInvalid">
              {{ loading ? 'Saving...' : (isEditing ? 'Update Department' : 'Save Department') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Building2, Plus, X, Pencil, Trash2 } from 'lucide-vue-next';
import api from '../services/api';

const departments = ref([]);
const showModal = ref(false);
const isEditing = ref(false);
const loading = ref(false);

const form = ref({
  departmentCode: '',
  departmentName: '',
  grossSalary: 0,
  totalDeduction: 0
});

const errors = ref({
  departmentName: '',
  grossSalary: '',
  totalDeduction: ''
});

const validateDeptName = () => {
  const regex = /^[a-zA-Z\s]*$/;
  if (form.value.departmentName && !regex.test(form.value.departmentName)) {
    errors.value.departmentName = 'Department name should only contain letters.';
  } else {
    errors.value.departmentName = '';
  }
};

const validateSalaries = () => {
  if (form.value.grossSalary < 0) {
    errors.value.grossSalary = 'Gross salary cannot be negative.';
  } else {
    errors.value.grossSalary = '';
  }
  
  if (form.value.totalDeduction < 0) {
    errors.value.totalDeduction = 'Deduction cannot be negative.';
  } else {
    errors.value.totalDeduction = '';
  }
};

const isFormInvalid = computed(() => {
  return errors.value.departmentName || 
         errors.value.grossSalary || 
         errors.value.totalDeduction ||
         !form.value.departmentCode ||
         !form.value.departmentName ||
         form.value.grossSalary === null ||
         form.value.totalDeduction === null;
});

const fetchDepartments = async () => {
  try {
    const response = await api.get('?route=departments');
    departments.value = response.data;
  } catch (error) {
    console.error('Error fetching departments', error);
  }
};

const openAddModal = () => {
  isEditing.value = false;
  form.value = {
    departmentCode: '',
    departmentName: '',
    grossSalary: 0,
    totalDeduction: 0
  };
  errors.value = {
    departmentName: '',
    grossSalary: '',
    totalDeduction: ''
  };
  showModal.value = true;
};

const handleEdit = (dept) => {
  isEditing.value = true;
  form.value = { ...dept };
  errors.value = {
    departmentName: '',
    grossSalary: '',
    totalDeduction: ''
  };
  showModal.value = true;
};

const handleDelete = async (departmentCode) => {
  if (confirm('Are you sure you want to delete this department? This may affect linked employees.')) {
    try {
      await api.delete('?route=departments', { data: { departmentCode } });
      fetchDepartments();
    } catch (error) {
      alert(error.response?.data?.message || 'Failed to delete department');
    }
  }
};

const handleSubmit = async () => {
  if (isFormInvalid.value) return;
  
  loading.value = true;
  try {
    if (isEditing.value) {
      await api.put('?route=departments', form.value);
    } else {
      await api.post('?route=departments', form.value);
    }
    showModal.value = false;
    fetchDepartments();
  } catch (error) {
    alert(error.response?.data?.message || 'Failed to save department');
  } finally {
    loading.value = false;
  }
};

onMounted(fetchDepartments);
</script>