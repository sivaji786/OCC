import React from 'react';
import { useNavigate } from 'react-router-dom';
import { ArrowLeft, TrendingUp, DollarSign } from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import { getOpportunities } from '../../services/api';

interface Opportunity {
    id: string;
    estimated_value: string;
    stage: string;
    probability?: string;
}

const PipelineAnalytics: React.FC = () => {
    const navigate = useNavigate();

    const { data: opportunities = [], isLoading } = useQuery({
        queryKey: ['opportunities'],
        queryFn: getOpportunities
    });

    const stages = [
        { id: 'prospect', name: 'Prospect' },
        { id: 'qualified', name: 'Qualified' },
        { id: 'technical_eval', name: 'Technical Eval' },
        { id: 'negotiation', name: 'Negotiation' },
        { id: 'approved', name: 'Approved' },
    ];

    const totalPipelineValue = opportunities.reduce((acc: number, curr: Opportunity) => acc + Number(curr.estimated_value), 0);
    const avgWinProb = opportunities.length > 0 ? Math.round(opportunities.reduce((acc: number, curr: Opportunity) => acc + (Number(curr.probability) || 0), 0) / opportunities.length) : 0;

    const getStageCount = (stageId: string) => opportunities.filter((o: Opportunity) => o.stage === stageId).length;

    if (isLoading) return <div className="flex justify-center p-12">Loading analytics...</div>;

    return (
        <div className="max-w-5xl mx-auto space-y-8">
            <div className="flex items-center space-x-4">
                <button
                    onClick={() => navigate('/pipeline')}
                    className="p-2 hover:bg-slate-100 rounded-full transition-colors text-slate-500"
                >
                    <ArrowLeft size={24} />
                </button>
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Pipeline Analytics</h1>
                    <p className="text-slate-500 mt-1">Insights and forecasting</p>
                </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div className="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
                    <div className="flex items-center text-indigo-600 mb-4">
                        <DollarSign className="mr-2" size={24} />
                        <span className="font-bold text-sm uppercase tracking-wider">Total Pipeline Value</span>
                    </div>
                    <p className="text-4xl font-extrabold text-slate-900">${totalPipelineValue.toLocaleString()}</p>
                    <p className="text-sm text-slate-500 mt-2">Across {opportunities.length} active opportunities</p>
                </div>
                <div className="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
                    <div className="flex items-center text-emerald-600 mb-4">
                        <TrendingUp className="mr-2" size={24} />
                        <span className="font-bold text-sm uppercase tracking-wider">Avg. Win Probability</span>
                    </div>
                    <p className="text-4xl font-extrabold text-slate-900">{avgWinProb}%</p>
                    <p className="text-sm text-slate-500 mt-2">Weighted by current stage</p>
                </div>
            </div>

            <div className="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
                <h3 className="font-bold text-lg text-slate-800 mb-6">Opportunities by Stage</h3>
                <div className="space-y-6">
                    {stages.map(stage => {
                        const count = getStageCount(stage.id);
                        const percentage = opportunities.length > 0 ? (count / opportunities.length) * 100 : 0;
                        return (
                            <div key={stage.id}>
                                <div className="flex justify-between text-sm mb-2">
                                    <span className="font-medium text-slate-700">{stage.name}</span>
                                    <span className="font-bold text-slate-900">{count} ({Math.round(percentage)}%)</span>
                                </div>
                                <div className="h-3 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div
                                        className={`h-full rounded-full transition-all duration-500 ${stage.id === 'approved' ? 'bg-emerald-500' : 'bg-primary-500'}`}
                                        style={{ width: `${percentage}%` }}
                                    ></div>
                                </div>
                            </div>
                        )
                    })}
                </div>
            </div>
        </div>
    );
};

export default PipelineAnalytics;
