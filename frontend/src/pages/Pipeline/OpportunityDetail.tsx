import React, { useState } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ChevronLeft } from 'lucide-react';
import { getOpportunity } from '../../services/api';
import OverviewTab from './Tabs/OverviewTab';
import FeasibilityTab from './Tabs/FeasibilityTab';
import ScoringTab from './Tabs/ScoringTab';
import StageHistoryTab from './Tabs/StageHistoryTab';

const OpportunityDetail: React.FC = () => {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const [activeTab, setActiveTab] = useState('overview');

    const { data: opportunity, isLoading } = useQuery({
        queryKey: ['opportunity', id],
        queryFn: () => getOpportunity(id!),
        enabled: !!id
    });

    if (isLoading) return <div className="p-8 text-center text-slate-500">Loading opportunity details...</div>;
    if (!opportunity) return <div className="p-8 text-center text-red-500">Opportunity not found</div>;

    const tabs = [
        { id: 'overview', label: 'Overview' },
        { id: 'feasibility', label: 'Feasibility' },
        { id: 'scoring', label: 'Scoring' },
        { id: 'history', label: 'Stage History' },
    ];

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <div className="flex items-center space-x-4">
                <button
                    onClick={() => navigate('/pipeline')}
                    className="p-2 hover:bg-slate-100 rounded-full transition-colors text-slate-500"
                >
                    <ChevronLeft size={24} />
                </button>
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">{opportunity.name}</h1>
                    <p className="text-slate-500">
                        {opportunity.client_name} • {opportunity.segment} • {opportunity.current_stage}
                    </p>
                </div>
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div className="border-b border-slate-200">
                    <nav className="flex -mb-px">
                        {tabs.map(tab => (
                            <button
                                key={tab.id}
                                onClick={() => setActiveTab(tab.id)}
                                className={`
                                    whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                                    ${activeTab === tab.id
                                        ? 'border-primary-500 text-primary-600'
                                        : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'}
                                `}
                            >
                                {tab.label}
                            </button>
                        ))}
                    </nav>
                </div>

                <div className="p-6">
                    {activeTab === 'overview' && <OverviewTab opportunity={opportunity} />}
                    {activeTab === 'feasibility' && <FeasibilityTab opportunityId={id!} />}
                    {activeTab === 'scoring' && <ScoringTab opportunityId={id!} />}
                    {activeTab === 'history' && <StageHistoryTab opportunityId={id!} />}
                </div>
            </div>
        </div>
    );
};

export default OpportunityDetail;
