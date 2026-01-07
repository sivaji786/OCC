import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { History, Clock, ArrowRight } from 'lucide-react';
import { getOpportunityStageHistory } from '../../../services/api';
import { LoadingSpinner } from '../../../components/common/index.tsx';

interface StageHistoryTabProps {
    opportunityId: string;
}

const StageHistoryTab: React.FC<StageHistoryTabProps> = ({ opportunityId }) => {

    const { data: history = [], isLoading } = useQuery({
        queryKey: ['stage-history', opportunityId],
        queryFn: () => getOpportunityStageHistory(Number(opportunityId)),
        enabled: !!opportunityId
    });

    if (isLoading) return <LoadingSpinner />;

    return (
        <div className="space-y-6">
            <h3 className="text-lg font-bold text-slate-900">Stage History</h3>

            {!Array.isArray(history) || history.length === 0 ? (
                <div className="bg-slate-50 rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                    <History size={48} className="mx-auto text-slate-300 mb-4" />
                    <p>No history available.</p>
                </div>
            ) : (
                <div className="relative border-l-2 border-slate-200 ml-3 space-y-8 py-4">
                    {history.map((stage: any, index: number) => {
                        const isCurrent = !stage.exited_at;
                        return (
                            <div key={stage.id || index} className="relative pl-8">
                                <span className={`absolute -left-[9px] top-1 h-4 w-4 rounded-full ring-4 ring-white ${isCurrent ? 'bg-primary-500' : 'bg-slate-300'}`}></span>
                                <div className="flex flex-col sm:flex-row sm:justify-between sm:items-start bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                                    <div>
                                        <h4 className={`font-bold text-sm ${isCurrent ? 'text-primary-700' : 'text-slate-900'}`}>
                                            {stage.stage_name}
                                        </h4>
                                        <div className="text-xs text-slate-500 mt-1 space-y-1">
                                            <p className="flex items-center"><Clock size={12} className="mr-1" /> Entered: {new Date(stage.entered_at).toLocaleDateString()}</p>
                                            {stage.exited_at && (
                                                <p className="flex items-center"><ArrowRight size={12} className="mr-1" /> Exited: {new Date(stage.exited_at).toLocaleDateString()}</p>
                                            )}
                                            {stage.comment && <p className="italic">"{stage.comment}"</p>}
                                        </div>
                                    </div>
                                    <span className="text-xs text-slate-400 font-medium sm:text-right mt-1 sm:mt-0">
                                        {isCurrent ? 'Current Stage' : 'Completed'}
                                    </span>
                                </div>
                            </div>
                        );
                    })}
                </div>
            )}
        </div>
    );
};

export default StageHistoryTab;
