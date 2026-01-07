import React from 'react';

interface StatsCardProps {
    title: string;
    value: string | number;
    subtext?: string;
    icon?: React.ElementType; // LucideIcon type implies ElementType
    iconColor?: 'blue' | 'green' | 'red' | 'yellow' | 'purple' | 'indigo' | 'orange' | 'slate';
    trend?: {
        value: string;
        direction: 'up' | 'down' | 'neutral';
    };
    onClick?: () => void;
    className?: string; // Allow custom classes like border-l-4
}

const colorMap = {
    blue: 'bg-blue-50 text-blue-600',
    green: 'bg-green-50 text-green-600',
    red: 'bg-red-50 text-red-600',
    yellow: 'bg-yellow-50 text-yellow-600',
    purple: 'bg-purple-50 text-purple-600',
    indigo: 'bg-indigo-50 text-indigo-600',
    orange: 'bg-orange-50 text-orange-600',
    slate: 'bg-slate-50 text-slate-600',
};

const StatsCard: React.FC<StatsCardProps> = ({
    title,
    value,
    subtext,
    icon: Icon,
    iconColor = 'blue',
    trend,
    onClick,
    className = ''
}) => {
    return (
        <div
            className={`bg-white p-6 rounded-xl border border-slate-200 shadow-sm ${onClick ? 'cursor-pointer hover:shadow-md transition' : ''} ${className}`}
            onClick={onClick}
        >
            <div className="flex items-center justify-between mb-4">
                <h3 className="text-sm font-medium text-slate-500">{title}</h3>
                {Icon && (
                    <div className={`p-2 rounded-lg ${colorMap[iconColor]}`}>
                        <Icon size={20} />
                    </div>
                )}
            </div>
            <p className="text-2xl font-bold text-slate-900">{value}</p>

            {(subtext || trend) && (
                <div className="flex items-center mt-1 space-x-2">
                    {trend && (
                        <span className={`text-xs font-medium ${trend.direction === 'up' ? 'text-green-600' :
                            trend.direction === 'down' ? 'text-red-600' : 'text-slate-600'
                            }`}>
                            {trend.direction === 'up' ? '↑' : trend.direction === 'down' ? '↓' : ''} {trend.value}
                        </span>
                    )}
                    {subtext && <p className="text-xs text-slate-500">{subtext}</p>}
                </div>
            )}
        </div>
    );
};

export default StatsCard;
