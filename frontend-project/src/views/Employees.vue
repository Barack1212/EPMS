<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
      <div class="flex items-center space-x-3">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
          <component :is="Users" class="w-6 h-6 text-blue-600" />
        </div>
        <div>
          <h2 class="text-2xl font-black text-slate-800 tracking-tight">Employees</h2>
          <p class="text-sm text-slate-500 font-medium">Manage your workforce and team structure</p>
        </div>
      </div>
      <button @click="openAddModal" class="bg-primary-600 text-white px-5 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200 flex items-center space-x-2">
        <component :is="UserPlus" class="w-5 h-5" />
        <span>Add New Employee</span>
      </button>
    </div>

    <!-- Employee Table -->
    <div class="table-container">
      <table class="min-w-full divide-y divide-slate-200">
        <thead>
          <tr>
            <th class="th-custom">ID Number</th>
            <th class="th-custom">Full Name</th>
            <th class="th-custom">Position & Dept</th>
            <th class="th-custom">Contact</th>
            <th class="th-custom text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-100">
          <tr v-for="emp in employees" :key="emp.employeeNumber" class="hover:bg-slate-50/80 transition-colors group">
            <td class="td-custom font-bold text-slate-900">{{ emp.employeeNumber }}</td>
            <td class="td-custom">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500 font-bold text-xs uppercase">
                  {{ emp.firstName[0] }}{{ emp.lastName[0] }}
                </div>
                <span class="font-medium text-slate-700">{{ emp.firstName }} {{ emp.lastName }}</span>
              </div>
            </td>
            <td class="td-custom">
              <div class="flex flex-col">
                <span class="font-bold text-slate-800">{{ emp.position }}</span>
                <span class="text-xs text-slate-400 font-bold uppercase tracking-tighter">{{ emp.departmentCode }}</span>
              </div>
            </td>
            <td class="td-custom text-slate-500 font-medium">{{ emp.telephone || 'N/A' }}</td>
            <td class="td-custom text-right">
              <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button @click="handleEdit(emp)" class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-all">
                  <component :is="Pencil" class="w-4 h-4" />
                </button>
                <button @click="handleDelete(emp.employeeNumber)" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                  <component :is="Trash2" class="w-4 h-4" />
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="employees.length === 0">
            <td colspan="5" class="px-6 py-12 text-center">
              <div class="flex flex-col items-center justify-center text-slate-400">
                <component :is="UserSearch" class="w-12 h-12 mb-3 opacity-20" />
                <p class="font-bold">No employees found in the directory.</p>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm animate-in fade-in duration-200">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-200">
        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ isEditing ? 'Edit Employee' : 'Add New Employee' }}</h3>
          <button @click="showModal = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition">
            <component :is="X" class="w-6 h-6" />
          </button>
        </div>
        <form @submit.prevent="handleSubmit" class="p-8 space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Employee Number</label>
              <input v-model="form.employeeNumber" type="text" class="input-field" placeholder="EMP-001" required :disabled="isEditing">
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Department</label>
              <select v-model="form.departmentCode" class="input-field appearance-none" required>
                <option value="">Select Department</option>
                <option v-for="dept in departments" :key="dept.departmentCode" :value="dept.departmentCode">
                  {{ dept.departmentName }}
                </option>
              </select>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">First Name</label>
              <input v-model="form.firstName" type="text" @input="validateFirstName" class="input-field" placeholder="John" required>
              <p v-if="errors.firstName" class="text-red-500 text-xs mt-1">{{ errors.firstName }}</p>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Last Name</label>
              <input v-model="form.lastName" type="text" @input="validateLastName" class="input-field" placeholder="Doe" required>
              <p v-if="errors.lastName" class="text-red-500 text-xs mt-1">{{ errors.lastName }}</p>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Position</label>
              <input v-model="form.position" type="text" @input="validatePosition" class="input-field" placeholder="Senior Developer">
              <p v-if="errors.position" class="text-red-500 text-xs mt-1">{{ errors.position }}</p>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Telephone</label>
              <input v-model="form.telephone" type="text" @input="validateTelephone" class="input-field" placeholder="0788123456">
              <p v-if="errors.telephone" class="text-red-500 text-xs mt-1">{{ errors.telephone }}</p>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Gender</label>
              <div class="flex space-x-4 pt-1">
                <label v-for="g in ['Male', 'Female', 'Other']" :key="g" class="flex items-center space-x-2 cursor-pointer group">
                  <input type="radio" v-model="form.gender" :value="g" class="w-4 h-4 text-primary-600 border-slate-300 focus:ring-primary-500">
                  <span class="text-sm font-medium text-slate-600 group-hover:text-slate-900 transition-colors">{{ g }}</span>
                </label>
              </div>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Address</label>
              <input v-model="form.address" type="text" class="input-field" placeholder="Kigali, Rwanda">
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-6 border-t border-slate-100">
            <button type="button" @click="showModal = false" class="px-6 py-3 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition">
              Cancel
            </button>
            <button type="submit" class="bg-primary-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-700 transition shadow-lg shadow-primary-200 disabled:opacity-50" :disabled="loading || isFormInvalid">
              {{ loading ? 'Saving...' : (isEditing ? 'Update Employee' : 'Register Employee') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Users, UserPlus, Pencil, Trash2, X, UserSearch } from 'lucide-vue-next';
import api from '../services/api';

const employees = ref([]);
const departments = ref([]);
const showModal = ref(false);
const isEditing = ref(false);
const loading = ref(false);

const form = ref({
  employeeNumber: '',
  firstName: '',
  lastName: '',
  address: '',
  position: '',
  telephone: '',
  gender: 'Male',
  departmentCode: ''
});

const errors = ref({
  firstName: '',
  lastName: '',
  position: '',
  telephone: ''
});

const validateFirstName = () => {
  const regex = /^[a-zA-Z\s]*$/;
  if (form.value.firstName && !regex.test(form.value.firstName)) {
    errors.value.firstName = 'First name should only contain letters.';
  } else {
    errors.value.firstName = '';
  }
};

const validateLastName = () => {
  const regex = /^[a-zA-Z\s]*$/;
  if (form.value.lastName && !regex.test(form.value.lastName)) {
    errors.value.lastName = 'Last name should only contain letters.';
  } else {
    errors.value.lastName = '';
  }
};

const validatePosition = () => {
  const regex = /^[a-zA-Z\s]*$/;
  if (form.value.position && !regex.test(form.value.position)) {
    errors.value.position = 'Position should only contain letters.';
  } else {
    errors.value.position = '';
  }
};

const validateTelephone = () => {
  const regex = /^\d*$/;
  if (form.value.telephone && !regex.test(form.value.telephone)) {
    errors.value.telephone = 'Telephone must contain only numbers.';
  } else if (form.value.telephone && form.value.telephone.length !== 10) {
    errors.value.telephone = 'Telephone must be exactly 10 digits.';
  } else {
    errors.value.telephone = '';
  }
};

const isFormInvalid = computed(() => {
  return errors.value.firstName || 
         errors.value.lastName || 
         errors.value.position || 
         errors.value.telephone ||
         !form.value.employeeNumber ||
         !form.value.firstName ||
         !form.value.lastName ||
         !form.value.departmentCode ||
         (form.value.telephone && form.value.telephone.length !== 10);
});

const fetchData = async () => {
  try {
    const [empRes, deptRes] = await Promise.all([
      api.get('?route=employees'),
      api.get('?route=departments')
    ]);
    employees.value = empRes.data;
    departments.value = deptRes.data;
  } catch (error) {
    console.error('Error fetching data', error);
  }
};

const openAddModal = () => {
  isEditing.value = false;
  form.value = {
    employeeNumber: '',
    firstName: '',
    lastName: '',
    address: '',
    position: '',
    telephone: '',
    gender: 'Male',
    departmentCode: ''
  };
  errors.value = {
    firstName: '',
    lastName: '',
    position: '',
    telephone: ''
  };
  showModal.value = true;
};

const handleEdit = (emp) => {
  isEditing.value = true;
  form.value = { ...emp };
  errors.value = {
    firstName: '',
    lastName: '',
    position: '',
    telephone: ''
  };
  showModal.value = true;
};

const handleDelete = async (employeeNumber) => {
  if (confirm('Are you sure you want to delete this employee?')) {
    try {
      await api.delete('?route=employees', { data: { employeeNumber } });
      fetchData();
    } catch (error) {
      alert(error.response?.data?.message || 'Failed to delete employee');
    }
  }
};

const handleSubmit = async () => {
  if (isFormInvalid.value) return;
  
  loading.value = true;
  try {
    if (isEditing.value) {
      await api.put('?route=employees', form.value);
    } else {
      await api.post('?route=employees', form.value);
    }
    showModal.value = false;
    fetchData();
  } catch (error) {
    alert(error.response?.data?.message || 'Failed to save employee');
  } finally {
    loading.value = false;
  }
};

onMounted(fetchData);
</script>