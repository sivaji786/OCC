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

export const getFeasibility = async (id: number) => {
    const response = await api.get(`/opportunities/${id}/feasibility`);
    return response.data;
};

export const saveFeasibility = async (id: number, data: any) => {
    const response = await api.post(`/opportunities/${id}/feasibility`, data);
    return response.data;
};

// Projects service
export const getProjects = async (params?: any) => {
    const response = await api.get('/projects', { params });
    return response.data;
};

export const getProject = async (id: string) => {
    const response = await api.get(`/projects/${id}`);
    return response.data;
};

// Opportunities service (Pipeline)
export const getOpportunities = async (params?: any) => {
    const response = await api.get('/opportunities', { params });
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
export const getResources = async (params?: any) => {
    const response = await api.get('/resources', { params });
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

export const getSectors = async () => (await api.get('/master-data/sectors')).data;
export const createSector = async (data: any) => (await api.post('/master-data/sectors', data)).data;
export const updateSector = async (id: number, data: any) => (await api.put(`/master-data/sectors/${id}`, data)).data; // Added this line is incorrect? No, it's correct syntax for single line arrow function with data argument is misplaced? No, (id, data) => ...
// Wait, my replacement logic for others was different (id is passed in url).
// Let's check updateBusinessUnit logic in api.ts?
// Step 133 import says updateBusinessUnit.
// I'll assume standard PUT.

export const deleteSector = async (id: number) => (await api.delete(`/master-data/sectors/${id}`)).data;

export const getRiskCategories = async () => (await api.get('/master-data/risk-categories')).data;
export const createRiskCategory = async (data: any) => (await api.post('/master-data/risk-categories', data)).data;
export const updateRiskCategory = async (id: number, data: any) => (await api.put(`/master-data/risk-categories/${id}`, data)).data;
export const deleteRiskCategory = async (id: number) => (await api.delete(`/master-data/risk-categories/${id}`)).data;

export const getCurrencies = async () => (await api.get('/master-data/currencies')).data;
export const createCurrency = async (data: any) => (await api.post('/master-data/currencies', data)).data;
export const updateCurrency = async (id: number, data: any) => (await api.put(`/master-data/currencies/${id}`, data)).data;
export const deleteCurrency = async (id: number) => (await api.delete(`/master-data/currencies/${id}`)).data;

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

// --- Financial Command & Control ---

// FMS
export const getAccounts = async (params?: any) => (await api.get('/fms/accounts', { params })).data;
export const createAccount = async (data: any) => (await api.post('/fms/accounts', data)).data;
export const updateAccount = async (id: number, data: any) => (await api.put(`/fms/accounts/${id}`, data)).data;
export const deleteAccount = async (id: number) => (await api.delete(`/fms/accounts/${id}`)).data;

export const getJournals = async (params?: any) => (await api.get('/fms/journals', { params })).data;
export const createJournal = async (data: any) => (await api.post('/fms/journals', data)).data;
export const postJournal = async (id: number) => (await api.post(`/fms/journals/${id}/post`)).data;

// Planning
export const getBudgets = async () => (await api.get('/planning/budgets')).data;
export const getBudget = async (id: number) => (await api.get(`/planning/budgets/${id}`)).data;
export const createBudget = async (data: any) => (await api.post('/planning/budgets', data)).data;

export const getForecasts = async () => (await api.get('/planning/forecasts')).data;
export const getForecast = async (id: number) => (await api.get(`/planning/forecasts/${id}`)).data;
export const createForecast = async (data: any) => (await api.post('/planning/forecasts', data)).data;
export const generateForecast = async (data: any) => (await api.post('/planning/forecasts/generate', data)).data;
export const copyBudget = async (data: any) => (await api.post('/planning/budgets/copy', data)).data;
export const copyForecast = async (data: any) => (await api.post('/planning/forecasts/copy', data)).data;

// Treasury
export const getBankAccounts = async () => (await api.get('/treasury/bank-accounts')).data;
export const createBankAccount = async (data: any) => (await api.post('/treasury/bank-accounts', data)).data;
export const getCashMovements = async () => (await api.get('/treasury/cash-movements')).data;
export const getCashPosition = async () => (await api.get('/treasury/cash-position')).data;

// Revenue
export const getContracts = async () => (await api.get('/revenue/contracts')).data;
export const getContract = async (id: number) => (await api.get(`/revenue/contracts/${id}`)).data;
export const createContract = async (data: any) => (await api.post('/revenue/contracts', data)).data;
export const getInvoices = async () => (await api.get('/revenue/invoices')).data;
export const getInvoice = async (id: number) => (await api.get(`/revenue/invoices/${id}`)).data;
export const downloadInvoice = async (id: number) => {
    const response = await api.get(`/revenue/invoices/${id}/download`, { responseType: 'blob' });
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `invoice_${id}.pdf`); // Updating to PDF
    document.body.appendChild(link);
    link.click();
    link.remove();
};
export const updateInvoiceStatus = async (id: number, status: string) => (await api.post(`/revenue/invoices/${id}/status`, { status })).data;
export const createInvoice = async (data: any) => (await api.post('/revenue/invoices', data)).data;

// Cost
export const getCostCenters = async () => (await api.get('/cost/cost-centers')).data;
export const createCostCenter = async (data: any) => (await api.post('/cost/cost-centers', data)).data;
export const getExpenses = async () => (await api.get('/cost/expenses')).data;
export const createExpense = async (data: any) => (await api.post('/cost/expenses', data)).data;

export const getProcurementRequests = async () => (await api.get('/cost/procurement-requests')).data;
export const createProcurementRequest = async (data: any) => (await api.post('/cost/procurement-requests', data)).data;
export const updateProcurementRequestStatus = async (id: number, status: string) => (await api.post(`/cost/procurement-requests/${id}/status`, { status })).data;

// Reports
export const getProjectProfitability = async (params?: any) => (await api.get('/reports/project-profitability', { params })).data;
export const getDepartmentSpend = async (params?: any) => (await api.get('/reports/department-spend', { params })).data;
export const getBudgetVariance = async (params?: any) => (await api.get('/reports/budget-variance', { params })).data;
export const getCashFlow = async (params?: any) => (await api.get('/reports/cash-flow', { params })).data;
export const getInvestmentPerformance = async (params?: any) => (await api.get('/reports/investment-performance', { params })).data;
export const getResourceUtilization = async (params?: any) => (await api.get('/reports/resource-utilization', { params })).data;
export const getCapitalAllocation = async () => (await api.get('/reports/capital-allocation')).data;
export const getFinancialStatements = async (params?: any) => (await api.get('/reports/financial-statements', { params })).data;


// Capital Management
export const getCapitalRequests = async () => (await api.get('/capital/requests')).data;
export const getCapitalRequest = async (id: number) => (await api.get(`/capital/requests/${id}`)).data;
export const createCapitalRequest = async (data: any) => (await api.post('/capital/requests', data)).data;
export const updateCapitalRequest = async (id: number, data: any) => (await api.put(`/capital/requests/${id}`, data)).data;
export const addCapitalRequestWorkflowStep = async (id: number, data: any) => (await api.post(`/capital/requests/${id}/workflow`, data)).data;
export const changeCapitalRequestStatus = async (id: number, data: any) => (await api.post(`/capital/requests/${id}/status`, data)).data;
export const getCapitalRequestStatusHistory = async (id: number) => (await api.get(`/capital/requests/${id}/status-history`)).data;
export const getAllowedStatuses = async (id: number) => (await api.get(`/capital/requests/${id}/allowed-statuses`)).data;
export const saveCapitalAllocation = async (id: number, data: any) => (await api.post(`/capital/requests/${id}/allocation`, data)).data;
export const getCapitalPerformance = async () => (await api.get('/capital/performance')).data;

// Pool Management
export const getPools = async () => {
    const response = await api.get('/pools');
    return response.data;
};

export const getPool = async (id: number) => {
    const response = await api.get(`/pools/${id}`);
    return response.data;
};

export const createPool = async (data: any) => {
    const response = await api.post('/pools', data);
    return response.data;
};

export const updatePool = async (id: number, data: any) => {
    const response = await api.put(`/pools/${id}`, data);
    return response.data;
};

export const addMandate = async (poolId: number, data: any) => {
    const response = await api.post(`/pools/${poolId}/mandates`, data);
    return response.data;
};

export const getInvestmentOpportunities = async () => {
    const response = await api.get('/investment-opportunities');
    return response.data;
};

export const createInvestmentOpportunity = async (data: any) => {
    const response = await api.post('/investment-opportunities', data);
    return response.data;
};

export const getInvestmentOpportunity = async (id: number) => {
    const response = await api.get(`/investment-opportunities/${id}`);
    return response.data;
};

export const updateInvestmentOpportunity = async (id: number, data: any) => {
    const response = await api.put(`/investment-opportunities/${id}`, data);
    return response.data;
};

export const getDeploymentPlans = async () => {
    const response = await api.get('/deployment-plans');
    return response.data;
};

export const createDeploymentPlan = async (data: any) => {
    const response = await api.post('/deployment-plans', data);
    return response.data;
};

// Asset Control
export const getAssets = async () => {
    const response = await api.get('/assets');
    return response.data;
};

export const getAsset = async (id: number) => {
    const response = await api.get(`/assets/${id}`);
    return response.data;
};

export const createAsset = async (data: any) => {
    const response = await api.post('/assets', data);
    return response.data;
};

export const updateAsset = async (id: number, data: any) => {
    const response = await api.put(`/assets/${id}`, data);
    return response.data;
};

export const addAssetLifecycleEvent = async (assetId: number, data: any) => {
    const response = await api.post(`/assets/${assetId}/lifecycle-events`, data);
    return response.data;
};

export const createDepreciationSchedule = async (assetId: number, data: any) => {
    const response = await api.post(`/assets/${assetId}/depreciation-schedule`, data);
    return response.data;
};

export const getDepreciationEntries = async (assetId: number) => {
    const response = await api.get(`/assets/${assetId}/depreciation-entries`);
    return response.data;
};

export const addAssetMaintenanceSchedule = async (assetId: number, data: any) => {
    const response = await api.post(`/assets/${assetId}/maintenance`, data);
    return response.data;
};

// Portfolio Management
export const getPortfolios = async () => {
    const response = await api.get('/portfolios');
    return response.data;
};

export const createPortfolio = async (data: any) => {
    const response = await api.post('/portfolios', data);
    return response.data;
};

export const getPortfolio = async (id: number) => {
    const response = await api.get(`/portfolios/${id}`);
    return response.data;
};

export const addPortfolioAsset = async (portfolioId: number, data: any) => {
    const response = await api.post(`/portfolios/${portfolioId}/assets`, data);
    return response.data;
};

export const addAssetValuation = async (assetId: number, data: any) => {
    const response = await api.post(`/portfolio-assets/${assetId}/valuations`, data);
    return response.data;
};

export const addRiskExposure = async (portfolioId: number, data: any) => {
    const response = await api.post(`/portfolios/${portfolioId}/risk-exposures`, data);
    return response.data;
};

// Notifications
export const getNotifications = async (params?: any) => (await api.get('/notifications', { params })).data;
export const getUnreadNotificationCount = async () => (await api.get('/notifications/unread-count')).data;
export const markNotificationAsRead = async (id: number) => (await api.post(`/notifications/${id}/read`)).data;
export const markAllNotificationsAsRead = async () => (await api.post('/notifications/mark-all-read')).data;
export const deleteNotification = async (id: number) => (await api.delete(`/notifications/${id}`)).data;
export const getNotificationPreferences = async () => (await api.get('/notifications/preferences')).data;
export const updateNotificationPreferences = async (preferences: any) => (await api.put('/notifications/preferences', preferences)).data;

// Audit Logs
export const getAuditLogs = async (params?: any) => (await api.get('/audit-logs', { params })).data;
export const getEntityAuditLogs = async (entityType: string, entityId: number) => (await api.get(`/audit-logs/entity/${entityType}/${entityId}`)).data;
export const getUserAuditLogs = async (userId: number) => (await api.get(`/audit-logs/user/${userId}`)).data;
export const exportAuditLogs = async (params?: any) => (await api.get('/audit-logs/export', { params })).data;

// --- Partnership & Collaboration ---
// Partners
export const getPartners = async (params?: any) => (await api.get('/partners', { params })).data;
export const getPartner = async (id: string | number) => (await api.get(`/partners/${id}`)).data;
export const createPartner = async (data: any) => (await api.post('/partners', data)).data;
export const updatePartner = async (id: string | number, data: any) => (await api.put(`/partners/${id}`, data)).data;
export const updatePartnerScore = async (id: string | number, data: any) => (await api.post(`/partners/${id}/score`, data)).data;

// Agreements
export const getAgreements = async (params?: any) => (await api.get('/partnerships/agreements', { params })).data;
export const createAgreement = async (data: any) => (await api.post('/partnerships/agreements', data)).data;
export const updateAgreement = async (id: string | number, data: any) => (await api.put(`/partnerships/agreements/${id}`, data)).data;
export const calculateAgreementShare = async (id: string | number, data: any) => (await api.post(`/partnerships/agreements/${id}/share-calc`, data)).data;

// Chat
export const getChatRooms = async () => (await api.get('/chat/rooms')).data;
export const createChatRoom = async (data: any) => (await api.post('/chat/rooms', data)).data;
export const getChatMessages = async (roomId: string | number, params?: any) => (await api.get(`/chat/rooms/${roomId}/messages`, { params })).data;
export const sendChatMessage = async (roomId: string | number, data: any) => (await api.post(`/chat/rooms/${roomId}/messages`, data)).data;

// Stakeholders
export const getStakeholders = async (params?: any) => (await api.get('/stakeholders', { params })).data;
export const createStakeholder = async (data: any) => (await api.post('/stakeholders', data)).data;
export const updateStakeholder = async (id: string | number, data: any) => (await api.put(`/stakeholders/${id}`, data)).data;
export const getStakeholderMatrix = async (params?: any) => (await api.get('/stakeholders/matrix', { params })).data;


// --- Phase 5: Project Execution ---
// WBS
export const getWBS = async (projectId: string | number) => (await api.get(`/projects/${projectId}/wbs`)).data;
export const getWBSTree = async (projectId: string | number) => (await api.get(`/projects/${projectId}/wbs-tree`)).data;
export const createWBS = async (data: any) => (await api.post('/wbs', data)).data;
export const updateWBS = async (id: number, data: any) => (await api.put(`/wbs/${id}`, data)).data;
export const deleteWBS = async (id: number) => (await api.delete(`/wbs/${id}`)).data;

// Tasks
export const getTasks = async (params?: any) => (await api.get('/tasks', { params })).data;
export const createTask = async (data: any) => (await api.post('/tasks', data)).data;
export const updateTask = async (id: number, data: any) => (await api.put(`/tasks/${id}`, data)).data;
export const deleteTask = async (id: number) => (await api.delete(`/tasks/${id}`)).data;
export const assignTask = async (id: number, data: any) => (await api.put(`/tasks/${id}/assign`, data)).data;
export const updateTaskStatus = async (id: number, status: string) => (await api.put(`/tasks/${id}/status`, { status })).data;

// Timesheets
export const getTimesheets = async (params?: any) => (await api.get('/timesheets', { params })).data;
export const createTimesheet = async (data: any) => (await api.post('/timesheets', data)).data;
export const bulkApproveTimesheets = async (ids: number[], approvedBy: number) => (await api.post('/timesheets/bulk-approve', { ids, approved_by: approvedBy })).data;

// Documents
export const getProjectDocuments = async (projectId: string | number) => (await api.get('/project-documents', { params: { project_id: projectId } })).data;
export const uploadProjectDocument = async (formData: FormData) => (await api.post('/documents/upload', formData, {
    headers: { 'Content-Type': 'multipart/form-data' }
})).data;
export const approveDocument = async (id: number, approvedBy: number) => (await api.post(`/documents/${id}/approve`, { approved_by: approvedBy })).data;

// Change Requests
export const getChangeRequests = async (params?: any) => (await api.get('/change-requests', { params })).data;
export const createChangeRequest = async (data: any) => (await api.post('/change-requests', data)).data;
export const assessChangeRequest = async (id: number, impact: any) => (await api.post(`/change-requests/${id}/assess`, { impact_assessment: impact })).data;
export const approveChangeRequest = async (id: number, status: 'Approved' | 'Rejected') => (await api.post(`/change-requests/${id}/approve`, { status })).data;

// --- Phase 5: Operations ---
// SOPs
export const getSOPs = async () => (await api.get('/operations')).data;
export const createSOP = async (data: any) => (await api.post('/operations', data)).data;

// Performance (KPIs)
export const getKPIs = async (params?: any) => (await api.get('/performance', { params })).data;
export const createKPI = async (data: any) => (await api.post('/performance', data)).data;
export const updateKPI = async (id: number, data: any) => (await api.put(`/performance/${id}`, data)).data;

// Risks
export const getRisks = async () => (await api.get('/risks')).data;
export const createRisk = async (data: any) => (await api.post('/risks', data)).data;

// --- Phase 5: Supply Chain ---
// Procurement
export const getPOs = async (params?: any) => (await api.get('/procurement', { params })).data;
export const createPO = async (data: any) => (await api.post('/procurement', data)).data;
export const receivePO = async (id: number) => (await api.post(`/procurement/${id}/receive`)).data;

// Inventory
export const getInventory = async () => (await api.get('/inventory')).data;
export const adjustInventory = async (data: any) => (await api.post('/inventory/adjust', data)).data;

export default api;

