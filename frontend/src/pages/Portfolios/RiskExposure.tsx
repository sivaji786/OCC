import React from 'react';
import StatsCard from '../../components/common/StatsCard';
import { ShieldAlert, AlertTriangle, CheckCircle } from 'lucide-react';

const RiskExposure: React.FC = () => {
    // Mock data as initial implementation
    const risks = [
        { id: 1, category: 'Market Risk', exposure: 150000, percentage: 15, strategy: 'Diversification across sectors' },
        { id: 2, category: 'Liquidity Risk', exposure: 50000, percentage: 5, strategy: 'Maintain 10% Cash reserves' },
        { id: 3, category: 'Credit Risk', exposure: 20000, percentage: 2, strategy: 'Invest in AAA rated bonds' }
    ];

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Risk Exposure</h1>
                    <p className="text-slate-500">Monitor and manage portfolio risk metrics</p>
                </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <StatsCard
                    title="High Risk Exposure"
                    value="$150,000"
                    subtext="Market Risk"
                    icon={AlertTriangle}
                    iconColor="red"
                    className="border-l-4 border-l-red-500"
                />
                <StatsCard
                    title="Medium Risk Exposure"
                    value="$50,000"
                    subtext="Liquidity Risk"
                    icon={ShieldAlert}
                    iconColor="yellow"
                    className="border-l-4 border-l-yellow-500"
                />
                <StatsCard
                    title="Low Risk Exposure"
                    value="$20,000"
                    subtext="Credit Risk"
                    icon={CheckCircle}
                    iconColor="green"
                    className="border-l-4 border-l-green-500"
                />
            </div>

            <div className="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div className="p-6 border-b border-slate-200">
                    <h3 className="font-bold text-slate-900">Risk Breakdown</h3>
                </div>
                <table className="min-w-full divide-y divide-slate-200">
                    <thead className="bg-slate-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                            <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Exposure Amount</th>
                            <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">% of Portfolio</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Mitigation Strategy</th>
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-slate-200">
                        {risks.map(risk => (
                            <tr key={risk.id}>
                                <td className="px-6 py-4 whitespace-nowrap font-medium text-slate-900">{risk.category}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-right text-slate-700">${risk.exposure.toLocaleString()}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-right text-slate-700">{risk.percentage}%</td>
                                <td className="px-6 py-4 text-slate-600">{risk.strategy}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
};

export default RiskExposure;
