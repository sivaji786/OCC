import React from 'react';
import { ClipboardCheck } from 'lucide-react';

interface FeasibilityTabProps {
    opportunityId: string;
}

const FeasibilityTab: React.FC<FeasibilityTabProps> = ({ opportunityId }) => {
    console.log("Feasibility for opportunity:", opportunityId);
    return (
        <div className="space-y-6">
            <h3 className="text-lg font-bold text-slate-900">Feasibility Study</h3>

            <div className="bg-white border border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-center">
                <ClipboardCheck size={48} className="text-slate-300 mb-4" />
                <h4 className="font-bold text-slate-700">No Feasibility Study Started</h4>
                <p className="text-slate-500 text-sm mt-2 max-w-md">
                    Initialize a feasibility study to assess scope, technical requirements, and financial viability.
                </p>
                <button className="mt-6 px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold hover:bg-primary-700 transition-colors">
                    Start Feasibility Study
                </button>
            </div>
        </div>
    );
};

export default FeasibilityTab;
