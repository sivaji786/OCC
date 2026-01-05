import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8080/api';

const api = axios.create({
    baseURL: API_URL,
    headers: {
        'Content-Type': 'application/json',
    },
});

// Request interceptor for JWT
api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => Promise.reject(error)
);

// Response interceptor for 401 handling
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response && error.response.status === 401) {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

// Dashboard service
export const getDashboardStats = async () => {
    const response = await api.get('/dashboard');
    return response.data;
};

export const evaluateOpportunity = async (id: number, data: any) => {
    const response = await api.post(`/opportunities/${id}/evaluate`, data);
    return response.data;
};

export const getOpportunityScores = async (id: number) => {
    const response = await api.get(`/opportunities/${id}/scores`);
    return response.data;
};

export const getOpportunityStageHistory = async (id: number) => {
    const response = await api.get(`/opportunities/${id}/stage-history`);
    return response.data;
};

// Projects service
export const getProjects = async () => {
    const response = await api.get('/projects');
    return response.data;
};

export const getProject = async (id: string) => {
    const response = await api.get(`/projects/${id}`);
    return response.data;
};

// Opportunities service (Pipeline)
export const getOpportunities = async () => {
    const response = await api.get('/opportunities');
    return response.data;
};

export const getOpportunity = async (id: string) => {
    const response = await api.get(`/opportunities/${id}`);
    return response.data;
};

export const createOpportunity = async (data: any) => {
    const response = await api.post('/opportunities', data);
    return response.data;
};

export const updateOpportunity = async (id: string, data: any) => {
    const response = await api.put(`/opportunities/${id}`, data);
    return response.data;
};

export const deleteOpportunity = async (id: string) => {
    const response = await api.delete(`/opportunities/${id}`);
    return response.data;
};

// Investments
export const getInvestments = async () => {
    const response = await api.get('/investments');
    return response.data;
};

export const getInvestment = async (id: number) => {
    const response = await api.get(`/investments/${id}`);
    return response.data;
};

export const createInvestment = async (data: any) => {
    const response = await api.post('/investments', data);
    return response.data;
};

export const updateInvestment = async (id: number, data: any) => {
    const response = await api.put(`/investments/${id}`, data);
    return response.data;
};

export const getInvestmentDocuments = async (id: number) => {
    const response = await api.get(`/investments/${id}/documents`);
    return response.data;
};

export const addInvestmentDocument = async (id: number, data: any) => {
    const response = await api.post(`/investments/${id}/documents`, data);
    return response.data;
};

export const getInvestmentDueDiligence = async (id: number) => {
    const response = await api.get(`/investments/${id}/due-diligence`);
    return response.data;
};

export const addInvestmentDueDiligence = async (id: number, data: any) => {
    const response = await api.post(`/investments/${id}/due-diligence`, data);
    return response.data;
};

export const getInvestmentFinancials = async (id: number) => {
    const response = await api.get(`/investments/${id}/financials`);
    return response.data;
};

export const addInvestmentFinancialRecord = async (id: number, data: any) => {
    const response = await api.post(`/investments/${id}/financial-records`, data);
    return response.data;
};

export const addInvestmentFinancialScenario = async (id: number, data: any) => {
    const response = await api.post(`/investments/${id}/financial-scenarios`, data);
    return response.data;
};

export const getInvestmentExitStrategy = async (id: number) => {
    const response = await api.get(`/investments/${id}/exit-strategy`);
    return response.data;
};

export const updateInvestmentExitStrategy = async (id: number, data: any) => {
    const response = await api.post(`/investments/${id}/exit-strategy`, data);
    return response.data;
};

// Resources service
export const getResources = async () => {
    const response = await api.get('/resources');
    return response.data;
};

export const getResource = async (id: string) => {
    const response = await api.get(`/resources/${id}`);
    return response.data;
};

export const getAvailableResources = async () => {
    const response = await api.get('/resources/available');
    return response.data;
};

export const allocateResource = async (data: any) => {
    const response = await api.post('/resources/allocate', data);
    return response.data;
};

export const createResource = async (data: any) => {
    const response = await api.post('/resources', data);
    return response.data;
};

export const updateResource = async (id: string, data: any) => {
    const response = await api.put(`/resources/${id}`, data);
    return response.data;
};

// Project CRUD operations
export const createProject = async (data: any) => {
    const response = await api.post('/projects', data);
    return response.data;
};

export const updateProject = async (id: string, data: any) => {
    const response = await api.put(`/projects/${id}`, data);
    return response.data;
};

export const deleteProject = async (id: string) => {
    const response = await api.delete(`/projects/${id}`);
    return response.data;
};

// Project Detail Tabs
export const getProjectMilestones = async (projectId: string) => {
    const response = await api.get(`/projects/${projectId}/milestones`);
    return response.data;
};

export const getProjectRisks = async (projectId: string) => {
    const response = await api.get(`/projects/${projectId}/risks`);
    return response.data;
};

export const getProjectResources = async (projectId: string) => {
    const response = await api.get(`/projects/${projectId}/resources`);
    return response.data;
};

export const getProjectSuppliers = async (projectId: string) => {
    const response = await api.get(`/projects/${projectId}/suppliers`);
    return response.data;
};

// Master Data APIs
export const getBusinessUnits = async () => {
    const response = await api.get('/master-data/business-units');
    return response.data;
};

export const createBusinessUnit = async (data: any) => {
    const response = await api.post('/master-data/business-units', data);
    return response.data;
};

export const updateBusinessUnit = async (id: number, data: any) => {
    const response = await api.put(`/master-data/business-units/${id}`, data);
    return response.data;
};

export const deleteBusinessUnit = async (id: number) => {
    const response = await api.delete(`/master-data/business-units/${id}`);
    return response.data;
};

export const getProjectTypes = async () => {
    const response = await api.get('/master-data/project-types');
    return response.data;
};

export const createProjectType = async (data: any) => {
    const response = await api.post('/master-data/project-types', data);
    return response.data;
};

export const updateProjectType = async (id: number, data: any) => {
    const response = await api.put(`/master-data/project-types/${id}`, data);
    return response.data;
};

export const deleteProjectType = async (id: number) => {
    const response = await api.delete(`/master-data/project-types/${id}`);
    return response.data;
};

export const getSkills = async () => {
    const response = await api.get('/master-data/skills');
    return response.data;
};

export const createSkill = async (data: any) => {
    const response = await api.post('/master-data/skills', data);
    return response.data;
};

export const updateSkill = async (id: number, data: any) => {
    const response = await api.put(`/master-data/skills/${id}`, data);
    return response.data;
};

export const deleteSkill = async (id: number) => {
    const response = await api.delete(`/master-data/skills/${id}`);
    return response.data;
};

export const getDepartments = async () => {
    const response = await api.get('/master-data/departments');
    return response.data;
};

export const createDepartment = async (data: any) => {
    const response = await api.post('/master-data/departments', data);
    return response.data;
};

export const updateDepartment = async (id: number, data: any) => {
    const response = await api.put(`/master-data/departments/${id}`, data);
    return response.data;
};

export const deleteDepartment = async (id: number) => {
    const response = await api.delete(`/master-data/departments/${id}`);
    return response.data;
};

export const getLocations = async () => {
    const response = await api.get('/master-data/locations');
    return response.data;
};

export const createLocation = async (data: any) => {
    const response = await api.post('/master-data/locations', data);
    return response.data;
};

export const updateLocation = async (id: number, data: any) => {
    const response = await api.put(`/master-data/locations/${id}`, data);
    return response.data;
};

// ... existing code ...

export const deleteLocation = async (id: number) => {
    const response = await api.delete(`/master-data/locations/${id}`);
    return response.data;
};

// Scoring Models
export const getScoringModels = async () => {
    const response = await api.get('/master-data/scoring-models');
    return response.data;
};

export const createScoringModel = async (data: any) => {
    const response = await api.post('/master-data/scoring-models', data);
    return response.data;
};

export const updateScoringModel = async (id: number, data: any) => {
    const response = await api.put(`/master-data/scoring-models/${id}`, data);
    return response.data;
};

export const deleteScoringModel = async (id: number) => {
    const response = await api.delete(`/master-data/scoring-models/${id}`);
    return response.data;
};

export const getScoringCriteria = async (modelId: number) => {
    const response = await api.get(`/master-data/scoring-models/${modelId}/criteria`);
    return response.data;
};

export default api;
