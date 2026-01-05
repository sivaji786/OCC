import React, { useState } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ChevronLeft } from 'lucide-react';
import { getInvestment } from '../../services/api';
import DocumentsTab from './Tabs/DocumentsTab';
import DueDiligenceTab from './Tabs/DueDiligenceTab';
import FinancialsTab from './Tabs/FinancialsTab';
import ExitStrategyTab from './Tabs/ExitStrategyTab';

const InvestmentDetail: React.FC = () => {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const [activeTab, setActiveTab] = useState('overview');

    const { data: investment, isLoading } = useQuery({
        queryKey: ['investment', id],
        queryFn: () => getInvestment(Number(id)),
        enabled: !!id
    });

    if (isLoading) return <div className="p-8 text-center text-slate-500">Loading investment details...</div>;
    if (!investment) return <div className="p-8 text-center text-red-500">Investment not found</div>;

    const tabs = [
        { id: 'overview', label: 'Overview' },
        { id: 'documents', label: 'Documents' },
        { id: 'due_diligence', label: 'Due Diligence' },
        { id: 'financials', label: 'Financials' },
        { id: 'exit_strategy', label: 'Exit Strategy' },
    ];

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <div className="flex items-center space-x-4">
                <button
                    onClick={() => navigate('/investments')}
                    className="p-2 hover:bg-slate-100 rounded-full transition-colors text-slate-500"
                >
                    <ChevronLeft size={24} />
                </button>
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">{investment.name}</h1>
                    <p className="text-slate-500">
                        {investment.type} • {investment.sector_id} • {investment.status}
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
                    {activeTab === 'overview' && (
                        <div className="space-y-6">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div className="space-y-4">
                                    <h3 className="text-lg font-bold text-slate-900">Description</h3>
                                    <p className="text-slate-600 leading-relaxed text-sm">
                                        {investment.description || 'No description provided.'}
                                    </p>
                                </div>
                                <div className="bg-slate-50 p-6 rounded-xl border border-slate-100 space-y-4">
                                    <h3 className="text-sm font-bold text-slate-900 uppercase tracking-wider">Key Details</h3>
                                    <dl className="grid grid-cols-2 gap-x-4 gap-y-4 text-sm">
                                        <div>
                                            <dt className="text-slate-500">Asset Name</dt>
                                            <dd className="font-medium text-slate-900">{investment.asset_name_or_project || '-'}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-slate-500">Geography</dt>
                                            <dd className="font-medium text-slate-900">{investment.geography || '-'}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-slate-500">Sponsor</dt>
                                            <dd className="font-medium text-slate-900">{investment.sponsor_id || '-'}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-slate-500">Currency</dt>
                                            <dd className="font-medium text-slate-900">{investment.currency_id || '-'}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    )}
                    {activeTab === 'documents' && <DocumentsTab investmentId={id!} />}
                    {activeTab === 'due_diligence' && <DueDiligenceTab investmentId={id!} />}
                    {activeTab === 'financials' && <FinancialsTab investmentId={id!} />}
                    {activeTab === 'exit_strategy' && <ExitStrategyTab investmentId={id!} />}
                </div>
            </div>
        </div>
    );
};

export default InvestmentDetail;
