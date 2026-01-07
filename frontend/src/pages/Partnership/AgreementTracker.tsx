import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { getAgreements } from '../../services/api'; // getAgreements is defined in api.ts
import { Card, LoadingSpinner } from '../../components/common';
import { FileText } from 'lucide-react';

const AgreementTracker: React.FC = () => {
    const { data: agreements, isLoading } = useQuery({
        queryKey: ['agreements'],
        queryFn: () => getAgreements()
    });

    if (isLoading) return <LoadingSpinner text="Loading agreements..." />;

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Active': return 'text-emerald-600 bg-emerald-50 border-emerald-100';
            case 'Draft': return 'text-slate-600 bg-slate-50 border-slate-100';
            case 'Expired': return 'text-red-600 bg-red-50 border-red-100';
            default: return 'text-gray-600 bg-gray-50 border-gray-100';
        }
    };

    return (
        <div className="space-y-6">
            <h1 className="text-2xl font-bold text-slate-900">Agreements</h1>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {agreements?.map((agreement: any) => (
                    <Card key={agreement.id} className="p-6">
                        <div className="flex justify-between items-start mb-4">
                            <div className="p-2 bg-blue-50 rounded text-blue-600">
                                <FileText size={20} />
                            </div>
                            <span className={`px-2 py-1 rounded text-xs font-bold border ${getStatusColor(agreement.status)}`}>
                                {agreement.status}
                            </span>
                        </div>

                        <h3 className="font-bold text-lg mb-1">{agreement.agreement_number}</h3>
                        <p className="text-sm text-slate-500 mb-4">{agreement.type}</p>

                        <div className="space-y-2 text-sm text-slate-700">
                            <div className="flex justify-between">
                                <span>Start Date:</span>
                                <span className="font-medium">{agreement.start_date}</span>
                            </div>
                            <div className="flex justify-between">
                                <span>End Date:</span>
                                <span className="font-medium">{agreement.end_date || 'N/A'}</span>
                            </div>
                            {agreement.revenue_share_pct && (
                                <div className="flex justify-between text-indigo-700 font-medium">
                                    <span>Rev Share:</span>
                                    <span>{agreement.revenue_share_pct}%</span>
                                </div>
                            )}
                        </div>
                    </Card>
                ))}
                {agreements?.length === 0 && (
                    <div className="col-span-full py-8 text-center text-gray-500">No agreements found.</div>
                )}
            </div>
        </div>
    );
};

export default AgreementTracker;
