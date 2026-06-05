<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <!-- Action Header -->
    <div class="flex justify-between items-center bg-white p-8 rounded-2xl border border-slate-100 shadow-sm print:hidden">
      <div class="flex items-center space-x-3">
        <div class="w-12 h-12 bg-slate-900 rounded-xl flex items-center justify-center">
          <component :is="FileText" class="w-6 h-6 text-white" />
        </div>
        <div>
          <h2 class="text-2xl font-black text-slate-800 tracking-tight">Payroll Report</h2>
          <p class="text-sm text-slate-500 font-medium">Export and audit monthly organization payroll</p>
        </div>
      </div>
      <div class="flex space-x-3">
        <button @click="printReport" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-black transition shadow-lg shadow-slate-200 flex items-center space-x-2">
          <component :is="Download" class="w-5 h-5" />
          <span>Export Professional PDF</span>
        </button>
      </div>
    </div>

    <!-- Report Content to be Exported -->
    <div id="report-content" class="bg-white p-12 rounded-2xl border border-slate-100 shadow-sm">
      <!-- PDF Header -->
      <div class="mb-10 border-b-4 border-slate-900 pb-8 flex justify-between items-end">
        <div>
          <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center">
              <component :is="FileText" class="w-6 h-6 text-white" />
            </div>
            <h1 class="text-3xl font-black uppercase tracking-widest text-slate-900">EPMS Administrator</h1>
          </div>
          <p class="text-slate-400 font-black uppercase text-[10px] tracking-[0.3em]">Official Payroll Audit Document</p>
          <p class="text-slate-500 font-bold text-sm mt-2 italic">Kigali, Rwanda | info@epms.gov.rw</p>
        </div>
        <div class="text-right">
          <div class="mb-4">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Report ID</p>
            <p class="text-sm font-bold text-slate-800">#REP-{{ new Date().getTime().toString().slice(-6) }}</p>
          </div>
          <div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Issue Date</p>
            <p class="text-sm font-bold text-slate-800">{{ new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) }}</p>
          </div>
        </div>
      </div>

      <!-- Main Data Table -->
      <div class="overflow-hidden">
        <table class="min-w-full">
          <thead>
            <tr class="border-b-2 border-slate-100">
              <th class="px-4 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Employee Details</th>
              <th class="px-4 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Position</th>
              <th class="px-4 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Department</th>
              <th class="px-4 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Period</th>
              <th class="px-4 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Net Payment</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="(item, index) in reports" :key="index" class="hover:bg-slate-50/50 transition-colors">
              <td class="px-4 py-6">
                <div class="flex flex-col">
                  <span class="font-black text-slate-800 text-sm">{{ item.firstName }} {{ item.lastName }}</span>
                  <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter mt-0.5">ID: EMP-0{{ index + 101 }}</span>
                </div>
              </td>
              <td class="px-4 py-6 text-sm text-slate-600 font-bold uppercase tracking-tighter">{{ item.position }}</td>
              <td class="px-4 py-6">
                <span class="px-3 py-1 bg-slate-900 text-white rounded-full text-[9px] font-black uppercase tracking-widest">
                  {{ item.department }}
                </span>
              </td>
              <td class="px-4 py-6 text-sm text-slate-500 font-bold tabular-nums">{{ formatMonth(item.month) }}</td>
              <td class="px-4 py-6 text-right">
                <div class="flex flex-col items-end">
                  <span class="font-black text-slate-900 text-lg tabular-nums">
                    {{ Number(item.netSalary).toLocaleString() }}
                  </span>
                  <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-0.5">RWF - Paid</span>
                </div>
              </td>
            </tr>
            <tr v-if="reports.length === 0">
              <td colspan="5" class="px-6 py-20 text-center">
                <div class="flex flex-col items-center justify-center text-slate-300">
                  <component :is="FileX" class="w-16 h-16 mb-4 opacity-30" />
                  <p class="font-black uppercase tracking-[0.2em] text-xs">No payroll records found for this period</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Report Footer -->
      <div class="mt-16 pt-10 border-t-2 border-slate-100 grid grid-cols-3 gap-8">
        <div class="space-y-4">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Prepared By</p>
          <div class="h-12 w-48 border-b-2 border-slate-200"></div>
          <p class="text-xs font-bold text-slate-600">Finance Administrator</p>
        </div>
        <div class="space-y-4 text-center">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Authorized Signature</p>
          <div class="h-12 w-48 border-b-2 border-slate-200 mx-auto"></div>
          <p class="text-xs font-bold text-slate-600">Managing Director</p>
        </div>
        <div class="space-y-4 text-right">
          <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Organization Stamp</p>
          <div class="h-20 w-20 border-2 border-dashed border-slate-200 rounded-full ml-auto flex items-center justify-center">
            <span class="text-[8px] text-slate-300 font-black uppercase text-center px-2">Official EPMS Seal</span>
          </div>
        </div>
      </div>
      
      <div class="mt-12 text-center">
        <p class="text-[9px] text-slate-300 font-black uppercase tracking-[0.4em]">This is a computer generated document - No physical signature required for internal use</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { FileText, Download, FileX } from 'lucide-vue-next';
import api from '../services/api';
import html2pdf from 'html2pdf.js';

const reports = ref([]);

const formatMonth = (m) => {
  if (!m) return '';
  const [year, month] = m.split('-');
  const date = new Date(year, month - 1);
  return date.toLocaleString('default', { month: 'long', year: 'numeric' });
};

const fetchReports = async () => {
  try {
    const response = await api.get('?route=reports');
    reports.value = response.data;
  } catch (error) {
    console.error('Error fetching reports', error);
  }
};

const printReport = () => {
  const element = document.getElementById('report-content');
  const opt = {
    margin: [0.5, 0.5],
    filename: `EPMS_Audit_Report_${new Date().getTime()}.pdf`,
    image: { type: 'jpeg', quality: 1 },
    html2canvas: { scale: 2, useCORS: true, letterRendering: true },
    jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' }
  };
  
  html2pdf().set(opt).from(element).save();
};

onMounted(fetchReports);
</script>

<style scoped>
.table-container {
  @apply overflow-x-auto;
}

@media print {
  body {
    background: white;
  }
  .print\:hidden {
    display: none !important;
  }
}
</style>
