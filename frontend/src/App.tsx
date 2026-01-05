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
const InvestmentDetail = lazy(() => import('./pages/Investments/InvestmentDetail.tsx'));
const OpportunityDetail = lazy(() => import('./pages/Pipeline/OpportunityDetail.tsx'));
const CreateOpportunity = lazy(() => import('./pages/Pipeline/CreateOpportunity.tsx'));
const PipelineAnalytics = lazy(() => import('./pages/Pipeline/PipelineAnalytics.tsx'));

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
              <Route path="/master-data/:entity/create" element={<MasterDataForm />} />
              <Route path="/master-data/:entity/edit/:id" element={<MasterDataForm />} />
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
