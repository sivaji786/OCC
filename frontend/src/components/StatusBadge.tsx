import React from 'react';

interface StatusBadgeProps {
    status: string;
}

const StatusBadge: React.FC<StatusBadgeProps> = ({ status }) => {
    const getStatusStyle = (status: string) => {
        const styles: Record<string, { bg: string; text: string; label: string }> = {
            'Draft': { bg: 'bg-gray-100', text: 'text-gray-800', label: 'Draft' },
            'Submitted': { bg: 'bg-blue-100', text: 'text-blue-800', label: 'Submitted' },
            'UnderReview': { bg: 'bg-yellow-100', text: 'text-yellow-800', label: 'Under Review' },
            'FinancialAnalysis': { bg: 'bg-purple-100', text: 'text-purple-800', label: 'Financial Analysis' },
            'ApprovalPending': { bg: 'bg-orange-100', text: 'text-orange-800', label: 'Approval Pending' },
            'Approved': { bg: 'bg-green-100', text: 'text-green-800', label: 'Approved' },
            'Rejected': { bg: 'bg-red-100', text: 'text-red-800', label: 'Rejected' },
            'Cancelled': { bg: 'bg-gray-100', text: 'text-gray-600', label: 'Cancelled' },
        };

        return styles[status] || { bg: 'bg-gray-100', text: 'text-gray-800', label: status };
    };

    const style = getStatusStyle(status);

    return (
        <span className={`px-3 py-1 rounded-full text-xs font-semibold ${style.bg} ${style.text}`}>
            {style.label}
        </span>
    );
};

export default StatusBadge;
