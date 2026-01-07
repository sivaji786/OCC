import React, { Suspense, lazy } from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';

// Layouts
const MainLayout = lazy(() => import('./layouts/MainLayout.tsx'));
const AuthLayout = lazy(() => import('./layouts/AuthLayout.tsx'));

// Pages
const Login = lazy(() => import('./pages/Auth/Login.tsx'));
const Dashboard = lazy(() => import('./pages/Dashboard.tsx'));
const ProjectList = lazy(() => import('./pages/Projects/ProjectList.tsx'));
const ProjectDetail = lazy(() => import('./pages/Projects/ProjectDetail.tsx'));
const PipelineBoard = lazy(() => import('./pages/Pipeline/PipelineBoard.tsx'));
const InvestmentList = lazy(() => import('./pages/Investments/InvestmentList.tsx'));
const CreateInvestment = lazy(() => import('./pages/Investments/CreateInvestment.tsx'));
const ResourceList = lazy(() => import('./pages/Resources/index.tsx'));
const CreateResource = lazy(() => import('./pages/Resources/CreateResource.tsx'));
const ResourceDetail = lazy(() => import('./pages/Resources/ResourceDetail.tsx'));
const MasterDataPage = lazy(() => import('./pages/MasterData/index.tsx'));
const MasterDataForm = lazy(() => import('./pages/MasterData/MasterDataForm.tsx'));
const ScoringModelForm = lazy(() => import('./pages/MasterData/ScoringModelForm.tsx'));
const InvestmentDetail = lazy(() => import('./pages/Investments/InvestmentDetail.tsx'));
const OpportunityDetail = lazy(() => import('./pages/Pipeline/OpportunityDetail.tsx'));
const CreateOpportunity = lazy(() => import('./pages/Pipeline/CreateOpportunity.tsx'));
const PipelineAnalytics = lazy(() => import('./pages/Pipeline/PipelineAnalytics.tsx'));

// Financial
const FMSDashboard = lazy(() => import('./pages/Financial/FMSDashboard.tsx'));
const COAManager = lazy(() => import('./pages/Financial/COAManager.tsx'));
const JournalManager = lazy(() => import('./pages/Financial/JournalManager.tsx'));
const BudgetPlanner = lazy(() => import('./pages/Financial/BudgetPlanner.tsx'));
const TreasuryDashboard = lazy(() => import('./pages/Financial/TreasuryDashboard.tsx'));
const ContractManager = lazy(() => import('./pages/Financial/ContractManager.tsx'));
const InvoiceManager = lazy(() => import('./pages/Financial/InvoiceManager.tsx'));
const CostManager = lazy(() => import('./pages/Financial/CostManager.tsx'));

// Capital Management
const CapitalRequests = lazy(() => import('./pages/Capital/CapitalRequests.tsx'));
const CapitalRequestDetail = lazy(() => import('./pages/Capital/CapitalRequestDetail.tsx'));
const CapitalAllocation = lazy(() => import('./pages/Capital/CapitalAllocation.tsx'));
const PerformanceDashboard = lazy(() => import('./pages/Capital/PerformanceDashboard.tsx'));

// Pool Management
const PoolDashboard = lazy(() => import('./pages/Pools/PoolDashboard.tsx'));
const Mandates = lazy(() => import('./pages/Pools/Mandates.tsx'));
const DealFlowBoard = lazy(() => import('./pages/Pools/DealFlowBoard.tsx'));
const DeploymentPlanner = lazy(() => import('./pages/Pools/DeploymentPlanner.tsx'));

// Reports
const Reports = lazy(() => import('./pages/Reports/index.tsx'));
const ReportViewer = lazy(() => import('./pages/Reports/ReportViewer.tsx'));


// Asset Control
const AssetRegister = lazy(() => import('./pages/Assets/AssetRegister.tsx'));
const MaintenanceCalendar = lazy(() => import('./pages/Assets/MaintenanceCalendar.tsx'));

// Portfolio Management
const PortfolioDashboard = lazy(() => import('./pages/Portfolios/PortfolioDashboard.tsx'));
const PortfolioDetail = lazy(() => import('./pages/Portfolios/PortfolioDetail.tsx'));
const RiskExposure = lazy(() => import('./pages/Portfolios/RiskExposure.tsx'));

// Partnership
const PartnerList = lazy(() => import('./pages/Partnership/PartnerList.tsx'));
const AgreementTracker = lazy(() => import('./pages/Partnership/AgreementTracker.tsx'));
const ChatHub = lazy(() => import('./pages/Communication/ChatHub.tsx'));
const StakeholderDashboard = lazy(() => import('./pages/Stakeholders/StakeholderDashboard.tsx'));

// Execution & Operations
const ProjectExecutionDashboard = lazy(() => import('./pages/Execution/Dashboard.tsx'));
const WBSTree = lazy(() => import('./pages/Execution/WBSTree.tsx'));
const TaskKanban = lazy(() => import('./pages/Execution/TaskKanban.tsx'));

// Operations
const OperationsDashboard = lazy(() => import('./pages/Operations/Dashboard.tsx'));
const SOPLibrary = lazy(() => import('./pages/Operations/SOPLibrary.tsx'));

// Supply Chain
const SupplyChainDashboard = lazy(() => import('./pages/SupplyChain/Dashboard.tsx'));

// Settings
const GeneralSettings = lazy(() => import('./pages/Settings/GeneralSettings.tsx'));
const UserManagement = lazy(() => import('./pages/Settings/UserManagement.tsx'));
const UserForm = lazy(() => import('./pages/Settings/UserForm.tsx'));
const UserRoleAssignment = lazy(() => import('./pages/Settings/UserRoleAssignment.tsx'));
const RoleManagement = lazy(() => import('./pages/Settings/RoleManagement.tsx'));
const RightsManagement = lazy(() => import('./pages/Settings/RightsManagement.tsx'));


const queryClient = new QueryClient();

const App: React.FC = () => {
  return (
    <QueryClientProvider client={queryClient}>
      <Router>
        <Suspense fallback={<div className="flex items-center justify-center h-screen font-medium">Loading...</div>}>
          <Routes>
            {/* Auth Routes */}
            <Route element={<AuthLayout />}>
              <Route path="/login" element={<Login />} />
              <Route path="/register" element={<div>Register</div>} />
            </Route>

            {/* App Routes */}
            <Route element={<MainLayout />}>
              <Route path="/" element={<Navigate to="/dashboard" replace />} />
              <Route path="/dashboard" element={<Dashboard />} />
              <Route path="/reports" element={<Reports />} />
              <Route path="/reports/:reportId" element={<ReportViewer />} />
              <Route path="/projects" element={<ProjectList />} />
              <Route path="/projects/:id" element={<ProjectDetail />} />
              <Route path="/pipeline" element={<PipelineBoard />} />
              <Route path="/pipeline/create" element={<CreateOpportunity />} />
              <Route path="/pipeline/analytics" element={<PipelineAnalytics />} />
              <Route path="/pipeline/:id" element={<OpportunityDetail />} />
              <Route path="/investments" element={<InvestmentList />} />
              <Route path="/investments/create" element={<CreateInvestment />} />
              <Route path="/investments/:id" element={<InvestmentDetail />} />
              <Route path="/investments/:id" element={<InvestmentDetail />} />
              <Route path="/resources" element={<ResourceList />} />
              <Route path="/resources/create" element={<CreateResource />} />
              <Route path="/resources/:id" element={<ResourceDetail />} />
              <Route path="/master-data" element={<MasterDataPage />} />

              {/* Specialized Master Data Forms */}
              <Route path="/master-data/scoring-models/create" element={<ScoringModelForm />} />
              <Route path="/master-data/scoring-models/edit/:id" element={<ScoringModelForm />} />

              {/* Generic Master Data Form */}
              <Route path="/master-data/:entity/create" element={<MasterDataForm />} />
              <Route path="/master-data/:entity/edit/:id" element={<MasterDataForm />} />

              {/* Financial Command & Control */}
              <Route path="/financial-dashboard" element={<FMSDashboard />} />
              <Route path="/fms/coa" element={<COAManager />} />
              <Route path="/fms/journals" element={<JournalManager />} />
              <Route path="/planning/budgets" element={<BudgetPlanner />} />
              <Route path="/planning/forecasts" element={<BudgetPlanner initialTab="forecasts" />} />
              <Route path="/treasury/cash-position" element={<TreasuryDashboard />} />
              <Route path="/treasury/bank-accounts" element={<TreasuryDashboard />} />
              <Route path="/revenue/contracts" element={<ContractManager />} />
              <Route path="/revenue/invoices" element={<InvoiceManager />} />
              <Route path="/cost/expenses" element={<CostManager />} />
              <Route path="/cost/expenses" element={<CostManager />} />
              <Route path="/cost/cost-centers" element={<CostManager />} />

              {/* Capital Management */}
              <Route path="/capital/requests" element={<CapitalRequests />} />
              <Route path="/capital/requests/:id" element={<CapitalRequestDetail />} />
              <Route path="/capital/allocation" element={<CapitalAllocation />} />
              <Route path="/capital/allocation" element={<CapitalAllocation />} />
              <Route path="/capital/performance" element={<PerformanceDashboard />} />

              {/* Pool Management */}
              <Route path="/pools" element={<PoolDashboard />} />
              <Route path="/pools/mandates" element={<Mandates />} />
              <Route path="/deal-flow" element={<DealFlowBoard />} />
              <Route path="/deployment" element={<DeploymentPlanner />} />

              {/* Asset Control */}
              <Route path="/assets" element={<AssetRegister />} />
              <Route path="/assets/maintenance" element={<MaintenanceCalendar />} />

              {/* Portfolio Management */}
              <Route path="/portfolios" element={<PortfolioDashboard />} />
              <Route path="/portfolios/:id" element={<PortfolioDetail />} />
              <Route path="/portfolios/risk" element={<RiskExposure />} />

              {/* Partnership */}
              <Route path="/partners" element={<PartnerList />} />
              <Route path="/partnerships/agreements" element={<AgreementTracker />} />
              <Route path="/chat" element={<ChatHub />} />
              <Route path="/stakeholders" element={<StakeholderDashboard />} />

              {/* Phase 5: Execution & Operations */}
              <Route path="/execution" element={<ProjectExecutionDashboard />} />
              <Route path="/execution/wbs" element={<WBSTree />} />
              <Route path="/execution/kanban" element={<TaskKanban />} />

              {/* Operations */}
              <Route path="/operations" element={<OperationsDashboard />} />
              <Route path="/operations/sops" element={<SOPLibrary />} />
              {/* Supply Chain */}
              <Route path="/supply-chain" element={<SupplyChainDashboard />} />

              {/* Add others as placeholder/later */}

              {/* Settings */}
              <Route path="/settings" element={<GeneralSettings />} />
              <Route path="/settings/users" element={<UserManagement />} />
              <Route path="/settings/users/new" element={<UserForm />} />
              <Route path="/settings/users/:userId/edit" element={<UserForm />} />
              <Route path="/settings/users/:userId/roles" element={<UserRoleAssignment />} />
              <Route path="/settings/roles" element={<RoleManagement />} />
              <Route path="/settings/rights" element={<RightsManagement />} />
            </Route>

            {/* Fallback */}
            <Route path="*" element={<Navigate to="/dashboard" replace />} />
          </Routes>
        </Suspense>
      </Router>
    </QueryClientProvider>
  );
};

export default App;
