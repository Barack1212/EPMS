import axios from 'axios';

const api = axios.create({
    baseURL: 'http://localhost/AHISHAKIYE_barack_National_Practical_Exam_2025/backend-project/',
    withCredentials: true,
    headers: {
        'Content-Type': 'application/json',
    }
});

export default api;
