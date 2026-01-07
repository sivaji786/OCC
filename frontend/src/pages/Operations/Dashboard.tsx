import React from 'react';
import { Card } from '../../components/common';
import { useQuery } from '@tanstack/react-query';
import { getKPIs, getRisks, getSOPs } from '../../services/api';
import { Activity, BookOpen, AlertTriangle } from 'lucide-react';
import { useNavigate } from 'react-router-dom';

const OperationsDashboard: React.FC = () => {
    const navigate = useNavigate();
    const { data: kpis } = useQuery({ queryKey: ['kpis'], queryFn: () => getKPIs() });
    const { data: risks } = useQuery({ queryKey: ['risks'], queryFn: () => getRisks() });
    const { data: sops } = useQuery({ queryKey: ['sops'], queryFn: () => getSOPs() });

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Green': return 'bg-emerald-100 text-emerald-800';
            case 'Yellow': return 'bg-amber-100 text-amber-800';
            case 'Red': return 'bg-red-100 text-red-800';
            default: return 'bg-slate-100';
        }
    };

    return (
        <div className="space-y-6">
            <h1 className="text-2xl font-bold text-slate-900">Operations Command Center</h1>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card className="p-6 cursor-pointer hover:shadow-lg" onClick={() => navigate('/operations/kpis')}>
                    <div className="flex justify-between items-center mb-4">
                        <div className="p-3 bg-blue-100 rounded-lg text-blue-600">
                            <Activity size={24} />
                        </div>
                        <span className="text-2xl font-bold">{kpis?.length || 0}</span>
                    </div>
                    <h3 className="font-bold text-slate-700">KPIs Monitored</h3>
                </Card>

                <Card className="p-6 cursor-pointer hover:shadow-lg" onClick={() => navigate('/operations/sops')}>
                    <div className="flex justify-between items-center mb-4">
                        <div className="p-3 bg-indigo-100 rounded-lg text-indigo-600">
                            <BookOpen size={24} />
                        </div>
                        <span className="text-2xl font-bold">{sops?.length || 0}</span>
                    </div>
                    <h3 className="font-bold text-slate-700">SOPs Active</h3>
                </Card>

                <Card className="p-6 cursor-pointer hover:shadow-lg" onClick={() => navigate('/operations/risks')}>
                    <div className="flex justify-between items-center mb-4">
                        <div className="p-3 bg-red-100 rounded-lg text-red-600">
                            <AlertTriangle size={24} />
                        </div>
                        <span className="text-2xl font-bold">{risks?.length || 0}</span>
                    </div>
                    <h3 className="font-bold text-slate-700">Operational Risks</h3>
                </Card>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <Card className="p-6">
                    <h3 className="font-bold text-lg mb-4">Performance Scorecard</h3>
                    <div className="space-y-3">
                        {kpis?.slice(0, 5).map((k: any) => (
                            <div key={k.id} className="flex justify-between items-center p-3 border-b border-slate-50 last:border-0">
                                <div>
                                    <div className="font-medium text-slate-800">{k.name}</div>
                                    <div className="text-xs text-slate-500">{k.kpi_code}</div>
                                </div>
                                <div className="flex items-center gap-4">
                                    <div className="text-right">
                                        <div className="text-sm font-bold">{k.actual_value || '-'} / {k.target_value}</div>
                                    </div>
                                    <div className={`px-2 py-1 rounded text-xs font-bold ${getStatusColor(k.status)}`}>
                                        {k.status}
                                    </div>
                                </div>
                            </div>
                        ))}
                        {(!kpis || kpis.length === 0) && <div className="text-center text-gray-400">No KPIs defined</div>}
                    </div>
                </Card>

                <Card className="p-6">
                    <h3 className="font-bold text-lg mb-4">Risk Heatmap (Top Risks)</h3>
                    <div className="space-y-3">
                        {risks?.sort((a: any, b: any) => b.risk_score - a.risk_score).slice(0, 5).map((r: any) => (
                            <div key={r.id} className="flex justify-between items-center p-3 border-b border-slate-50">
                                <div>
                                    <div className="font-medium text-slate-800">{r.description.substring(0, 50)}...</div>
                                    <div className="text-xs text-slate-500">{r.category}</div>
                                </div>
                                <div className={`w-8 h-8 rounded-full flex items-center justify-center font-bold text-white ${r.risk_score >= 15 ? 'bg-red-500' : r.risk_score >= 8 ? 'bg-orange-500' : 'bg-yellow-500'
                                    }`}>
                                    {r.risk_score}
                                </div>
                            </div>
                        ))}
                        {(!risks || risks.length === 0) && <div className="text-center text-gray-400">No risks identified</div>}
                    </div>
                </Card>
            </div>
        </div>
    );
};

export default OperationsDashboard;
