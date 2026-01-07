import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { getStakeholders } from '../../services/api';
import { Card, LoadingSpinner, Button } from '../../components/common';
import { ScatterChart, Scatter, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, ReferenceLine } from 'recharts';

const StakeholderDashboard: React.FC = () => {
    const { data: stakeholders, isLoading } = useQuery({
        queryKey: ['stakeholders'],
        queryFn: () => getStakeholders()
    });

    // Transform matrix data for chart if needed, or stick to list logic
    // Actually ScatterChart needs x (Interest) and y (Power)
    const chartData = stakeholders?.map((s: any) => ({
        ...s,
        x: s.interest_score,
        y: s.power_score,
        z: 1 // Bubble size
    })) || [];

    if (isLoading) return <LoadingSpinner text="Loading stakeholders..." />;

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h1 className="text-2xl font-bold text-slate-900">Stakeholder Management</h1>
                <Button onClick={() => alert('TODO: Add Stakeholder Modal')}>Add Stakeholder</Button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {/* Power-Interest Matrix */}
                <Card className="p-6">
                    <h3 className="text-lg font-bold mb-4">Power-Interest Matrix</h3>
                    <div className="h-80 w-full relative">
                        <ResponsiveContainer width="100%" height="100%">
                            <ScatterChart margin={{ top: 20, right: 20, bottom: 20, left: 20 }}>
                                <CartesianGrid />
                                <XAxis type="number" dataKey="x" name="Interest" unit="" domain={[0, 6]} label={{ value: 'Interest', position: 'insideBottom', offset: -10 }} />
                                <YAxis type="number" dataKey="y" name="Power" unit="" domain={[0, 6]} label={{ value: 'Power', angle: -90, position: 'insideLeft' }} />
                                <Tooltip cursor={{ strokeDasharray: '3 3' }} />
                                <ReferenceLine x={3} stroke="red" label="Avg Interest" />
                                <ReferenceLine y={3} stroke="red" label="Avg Power" />
                                <Scatter name="Stakeholders" data={chartData} fill="#8884d8" />
                            </ScatterChart>
                        </ResponsiveContainer>
                        {/* Quadrant labels manually placed or conceptual */}
                        <div className="absolute top-2 right-2 text-xs font-bold text-gray-500">Manage Closely</div>
                        <div className="absolute top-2 left-2 text-xs font-bold text-gray-500">Keep Satisfied</div>
                        <div className="absolute bottom-8 right-2 text-xs font-bold text-gray-500">Keep Informed</div>
                        <div className="absolute bottom-8 left-2 text-xs font-bold text-gray-500">Monitor</div>
                    </div>
                </Card>

                {/* Priority list */}
                <Card className="p-6">
                    <h3 className="text-lg font-bold mb-4">High Priority Stakeholders</h3>
                    <div className="space-y-4">
                        {stakeholders?.filter((s: any) => s.priority === 'High').map((s: any) => (
                            <div key={s.id} className="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100">
                                <div>
                                    <div className="font-bold text-red-900">{s.name}</div>
                                    <div className="text-sm text-red-700">{s.organization}</div>
                                </div>
                                <div className="text-red-800 font-semibold">{s.stakeholder_type}</div>
                            </div>
                        ))}
                        {stakeholders?.filter((s: any) => s.priority === 'High').length === 0 && (
                            <div className="text-gray-500">No high priority stakeholders.</div>
                        )}
                    </div>
                </Card>
            </div>

            {/* List */}
            <Card className="p-6">
                <h3 className="text-lg font-bold mb-4">All Stakeholders</h3>
                <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="border-b border-gray-200">
                                <th className="py-3 font-semibold text-slate-700">Name</th>
                                <th className="py-3 font-semibold text-slate-700">Organization</th>
                                <th className="py-3 font-semibold text-slate-700">Type</th>
                                <th className="py-3 font-semibold text-slate-700">Power</th>
                                <th className="py-3 font-semibold text-slate-700">Interest</th>
                                <th className="py-3 font-semibold text-slate-700">Priority</th>
                            </tr>
                        </thead>
                        <tbody>
                            {stakeholders?.map((s: any) => (
                                <tr key={s.id} className="border-b border-gray-100 hover:bg-gray-50">
                                    <td className="py-3">{s.name}</td>
                                    <td className="py-3">{s.organization}</td>
                                    <td className="py-3">{s.stakeholder_type}</td>
                                    <td className="py-3">{s.power_score}</td>
                                    <td className="py-3">{s.interest_score}</td>
                                    <td className="py-3">
                                        <span className={`px-2 py-1 rounded text-xs font-bold ${s.priority === 'High' ? 'bg-red-100 text-red-800' :
                                            s.priority === 'Medium' ? 'bg-yellow-100 text-yellow-800' :
                                                'bg-blue-100 text-blue-800'
                                            }`}>
                                            {s.priority}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </Card>
        </div>
    );
};

export default StakeholderDashboard;
