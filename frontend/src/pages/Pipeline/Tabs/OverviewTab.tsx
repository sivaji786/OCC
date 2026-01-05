import React from 'react';

interface OverviewTabProps {
    opportunity: any;
}

const OverviewTab: React.FC<OverviewTabProps> = ({ opportunity }) => {
    return (
        <div className="space-y-6">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div className="space-y-4">
                    <h3 className="text-lg font-bold text-slate-900">Opportunity Details</h3>
                    <dl className="grid grid-cols-1 gap-y-4 text-sm">
                        <div>
                            <dt className="text-slate-500">Estimated Value</dt>
                            <dd className="font-bold text-slate-900 text-lg">${parseFloat(opportunity.estimated_value).toLocaleString()}</dd>
                        </div>
                        <div>
                            <dt className="text-slate-500">Win Probability</dt>
                            <dd className="font-medium text-slate-900">{opportunity.computed_win_probability || opportunity.base_win_probability}%</dd>
                        </div>
                        <div>
                            <dt className="text-slate-500">Source</dt>
                            <dd className="font-medium text-slate-900">{opportunity.origin_source || '-'}</dd>
                        </div>
                    </dl>
                </div>
                <div className="bg-slate-50 p-6 rounded-xl border border-slate-100">
                    <h3 className="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Pipeline Metrics</h3>
                    <div className="space-y-4">
                        <div className="flex justify-between items-center text-sm">
                            <span className="text-slate-500">Current Stage</span>
                            <span className="font-bold text-primary-600 bg-primary-50 px-3 py-1 rounded-full">{opportunity.current_stage}</span>
                        </div>
                        <div className="flex justify-between items-center text-sm">
                            <span className="text-slate-500">Expected Start Date</span>
                            <span className="font-medium text-slate-900">{opportunity.expected_start_date || 'TBD'}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default OverviewTab;
