import React from 'react';
import { CheckCircle, Circle, Clock, XCircle } from 'lucide-react';

interface StatusHistoryItem {
    id: number;
    from_status: string | null;
    to_status: string;
    changed_by_name: string;
    comments: string | null;
    created_at: string;
}

interface StatusTimelineProps {
    history: StatusHistoryItem[];
    currentStatus: string;
}

const StatusTimeline: React.FC<StatusTimelineProps> = ({ history, currentStatus }) => {
    const getStatusIcon = (status: string) => {
        if (status === 'Approved') {
            return <CheckCircle className="w-5 h-5 text-green-600" />;
        } else if (status === 'Rejected' || status === 'Cancelled') {
            return <XCircle className="w-5 h-5 text-red-600" />;
        } else if (status === currentStatus) {
            return <Clock className="w-5 h-5 text-blue-600" />;
        }
        return <Circle className="w-5 h-5 text-gray-400" />;
    };

    const getStatusColor = (status: string) => {
        if (status === 'Approved') return 'border-green-600 bg-green-50';
        if (status === 'Rejected' || status === 'Cancelled') return 'border-red-600 bg-red-50';
        if (status === currentStatus) return 'border-blue-600 bg-blue-50';
        return 'border-gray-300 bg-gray-50';
    };

    const getStatusLabel = (status: string) => {
        const labels: Record<string, string> = {
            'Draft': 'Draft',
            'Submitted': 'Submitted',
            'UnderReview': 'Under Review',
            'FinancialAnalysis': 'Financial Analysis',
            'ApprovalPending': 'Approval Pending',
            'Approved': 'Approved',
            'Rejected': 'Rejected',
            'Cancelled': 'Cancelled',
        };
        return labels[status] || status;
    };

    if (!history || !Array.isArray(history) || history.length === 0) {
        return (
            <div className="text-center py-8 text-gray-500">
                No status history available
            </div>
        );
    }

    return (
        <div className="space-y-4">
            {history.map((item, index) => (
                <div key={item.id} className="flex gap-4">
                    {/* Timeline line */}
                    <div className="flex flex-col items-center">
                        <div className={`p-2 rounded-full border-2 ${getStatusColor(item.to_status)}`}>
                            {getStatusIcon(item.to_status)}
                        </div>
                        {index < history.length - 1 && (
                            <div className="w-0.5 h-full bg-gray-200 my-1 flex-1 min-h-[40px]"></div>
                        )}
                    </div>

                    {/* Content */}
                    <div className="flex-1 pb-8">
                        <div className="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
                            <div className="flex justify-between items-start mb-2">
                                <div>
                                    <h4 className="font-semibold text-gray-900">
                                        {getStatusLabel(item.to_status)}
                                    </h4>
                                    {item.from_status && (
                                        <p className="text-sm text-gray-500">
                                            From: {getStatusLabel(item.from_status)}
                                        </p>
                                    )}
                                </div>
                                <span className="text-xs text-gray-400">
                                    {new Date(item.created_at).toLocaleString()}
                                </span>
                            </div>
                            <p className="text-sm text-gray-600 mb-2">
                                Changed by: <span className="font-medium">{item.changed_by_name || 'Unknown'}</span>
                            </p>
                            {item.comments && (
                                <div className="mt-2 p-2 bg-gray-50 rounded text-sm text-gray-700">
                                    <span className="font-medium">Comments:</span> {item.comments}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            ))}
        </div>
    );
};

export default StatusTimeline;
