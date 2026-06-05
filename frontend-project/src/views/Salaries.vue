<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
      <div class="flex items-center space-x-3">
        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
          <component :is="Banknote" class="w-6 h-6 text-purple-600" />
        </div>
        <div>
          <h2 class="text-2xl font-black text-slate-800 tracking-tight">Salaries</h2>
          <p class="text-sm text-slate-500 font-medium">Process and manage employee payroll records</p>
        </div>
      </div>
      <button @click="openAddModal" class="bg-primary-600 text-white px-5 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200 flex items-center space-x-2">
        <component :is="CreditCard" class="w-5 h-5" />
        <span>Process Salary</span>
      </button>
    </div>

    <div class="table-container">
      <table class="min-w-full divide-y divide-slate-200">
        <thead>
          <tr>
            <th class="th-custom">Employee ID</th>
            <th class="th-custom">Period</th>
            <th class="th-custom text-right">Gross Pay</th>
            <th class="th-custom text-right">Deductions</th>
            <th class="th-custom text-right">Net Amount</th>
            <th class="th-custom text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-100">
          <tr v-for="sal in salaries" :key="sal.salaryId" class="hover:bg-slate-50/80 transition-colors group">
            <td class="td-custom">
              <span class="font-bold text-slate-700">{{ sal.employeeNumber }}</span>
            </td>
            <td class="td-custom">
              <span class="px-3 py-1 bg-primary-50 text-primary-600 rounded-full font-bold text-xs">
                {{ formatMonth(sal.month) }}
              </span>
            </td>
            <td class="td-custom text-right font-medium text-slate-600 tabular-nums">
              {{ Number(sal.grossSalary).toLocaleString() }}
            </td>
            <td class="td-custom text-right font-medium text-red-400 tabular-nums">
              -{{ Number(sal.totalDeduction).toLocaleString() }}
            </td>
            <td class="td-custom text-right">
              <span class="font-black text-green-600 tabular-nums text-base">
                {{ Number(sal.netSalary).toLocaleString() }} <span class="text-[10px] text-slate-400 font-normal">RWF</span>
              </span>
            </td>
            <td class="td-custom text-right">
              <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button @click="handleEdit(sal)" class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-all">
                  <component :is="Pencil" class="w-4 h-4" />
                </button>
                <button @click="handleDelete(sal.salaryId)" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                  <component :is="Trash2" class="w-4 h-4" />
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="salaries.length === 0">
            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
              <p class="font-bold">No salary records found for the current period.</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm animate-in fade-in duration-200">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-200">
        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ isEditing ? 'Update Salary Record' : 'Process Payroll' }}</h3>
          <button @click="showModal = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition">
            <component :is="X" class="w-6 h-6" />
          </button>
        </div>
        <form @submit.prevent="handleSubmit" class="p-8 space-y-5">
          <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700">Select Employee</label>
            <select v-model="form.employeeNumber" @change="autoFill" class="input-field appearance-none" required :disabled="isEditing">
              <option value="">Search employee...</option>
              <option v-for="emp in employees" :key="emp.employeeNumber" :value="emp.employeeNumber">
                {{ emp.firstName }} {{ emp.lastName }} ({{ emp.employeeNumber }})
              </option>
            </select>
          </div>
          <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700">Payroll Month</label>
            <input v-model="form.month" type="month" class="input-field" required>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700 text-xs uppercase tracking-tighter">Gross Salary</label>
              <input v-model.number="form.grossSalary" type="number" @input="validateSalaries" class="input-field" required>
              <p v-if="errors.grossSalary" class="text-red-500 text-xs mt-1">{{ errors.grossSalary }}</p>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700 text-xs uppercase tracking-tighter">Deduction</label>
              <input v-model.number="form.totalDeduction" type="number" @input="validateSalaries" class="input-field" required>
              <p v-if="errors.totalDeduction" class="text-red-500 text-xs mt-1">{{ errors.totalDeduction }}</p>
            </div>
          </div>
          
          <div class="bg-primary-600/5 p-5 rounded-2xl border border-primary-100">
            <div class="flex justify-between items-center">
              <span class="text-sm font-bold text-slate-500 uppercase tracking-wider">Estimated Net Amount</span>
              <span class="text-2xl font-black text-primary-600 tabular-nums">
                {{ (form.grossSalary - form.totalDeduction).toLocaleString() }} <span class="text-xs">RWF</span>
              </span>
            </div>
          </div>

          <div class="flex justify-end space-x-3 pt-4">
            <button type="button" @click="showModal = false" class="px-6 py-3 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition">
              Cancel
            </button>
            <button type="submit" class="bg-primary-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200 disabled:opacity-50" :disabled="loading || isFormInvalid">
              {{ loading ? 'Processing...' : (isEditing ? 'Update Record' : 'Confirm Payment') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Banknote, CreditCard, X, Pencil, Trash2 } from 'lucide-vue-next';
import api from '../services/api';

const salaries = ref([]);
const employees = ref([]);
const departments = ref([]);
const showModal = ref(false);
const isEditing = ref(false);
const loading = ref(false);

const form = ref({
  salaryId: null,
  employeeNumber: '',
  month: new Date().toISOString().slice(0, 7),
  grossSalary: 0,
  totalDeduction: 0
});

const errors = ref({
  grossSalary: '',
  totalDeduction: ''
});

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
  return errors.value.grossSalary || 
         errors.value.totalDeduction ||
         !form.value.employeeNumber ||
         !form.value.month ||
         form.value.grossSalary === null ||
         form.value.totalDeduction === null;
});

const formatMonth = (m) => {
  const [year, month] = m.split('-');
  const date = new Date(year, month - 1);
  return date.toLocaleString('default', { month: 'long', year: 'numeric' });
};

const fetchData = async () => {
  try {
    const [salRes, empRes, deptRes] = await Promise.all([
      api.get('?route=salaries'),
      api.get('?route=employees'),
      api.get('?route=departments')
    ]);
    salaries.value = salRes.data;
    employees.value = empRes.data;
    departments.value = deptRes.data;
  } catch (error) {
    console.error('Error fetching data', error);
  }
};

const openAddModal = () => {
  isEditing.value = false;
  form.value = {
    salaryId: null,
    employeeNumber: '',
    month: new Date().toISOString().slice(0, 7),
    grossSalary: 0,
    totalDeduction: 0
  };
  errors.value = {
    grossSalary: '',
    totalDeduction: ''
  };
  showModal.value = true;
};

const handleEdit = (sal) => {
  isEditing.value = true;
  form.value = { ...sal };
  errors.value = {
    grossSalary: '',
    totalDeduction: ''
  };
  showModal.value = true;
};

const handleDelete = async (salaryId) => {
  if (confirm('Are you sure you want to delete this salary record?')) {
    try {
      await api.delete('?route=salaries', { data: { salaryId } });
      fetchData();
    } catch (error) {
      alert(error.response?.data?.message || 'Failed to delete salary record');
    }
  }
};

const autoFill = () => {
  const emp = employees.value.find(e => e.employeeNumber === form.value.employeeNumber);
  if (emp) {
    const dept = departments.value.find(d => d.departmentCode === emp.departmentCode);
    if (dept) {
      form.value.grossSalary = Number(dept.grossSalary);
      form.value.totalDeduction = Number(dept.totalDeduction);
      validateSalaries();
    }
  }
};

const handleSubmit = async () => {
  if (isFormInvalid.value) return;
  
  loading.value = true;
  try {
    if (isEditing.value) {
      await api.put('?route=salaries', form.value);
    } else {
      await api.post('?route=salaries', form.value);
    }
    showModal.value = false;
    fetchData();
  } catch (error) {
    alert(error.response?.data?.message || 'Failed to save salary');
  } finally {
    loading.value = false;
  }
};

onMounted(fetchData);
</script>