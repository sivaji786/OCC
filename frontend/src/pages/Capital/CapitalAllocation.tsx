import React, { useState, useEffect } from 'react';
import { getCapitalRequests } from '../../services/api';
import { PieChart, Pie, Cell, ResponsiveContainer, Tooltip, Legend } from 'recharts';
import StatsCard from '../../components/common/StatsCard';
import { BadgeDollarSign, CheckCircle2 } from 'lucide-react';

const CapitalAllocation: React.FC = () => {
    const [requests, setRequests] = useState<any[]>([]);

    useEffect(() => {
        const fetch = async () => {
            const data = await getCapitalRequests();
            // Filter only approved requests for allocation
            setRequests(data.filter((r: any) => r.status === 'Approved' || r.status === 'ApprovalPending'));
        };
        fetch();
    }, []);

    const data = [
        { name: 'Allocated CAPEX', value: 400000 },
        { name: 'Allocated OPEX', value: 300000 },
        { name: 'Remaining Pool', value: 300000 },
    ];

    const COLORS = ['#0088FE', '#00C49F', '#FFBB28', '#FF8042'];

    return (
        <div className="p-6">
            <h1 className="text-2xl font-bold text-gray-800 mb-6">Capital Allocation</h1>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div className="bg-white p-6 rounded-xl shadow-sm border border-gray-100 col-span-2">
                    <h2 className="text-lg font-semibold mb-4">Allocation Overview</h2>
                    <div className="h-64">
                        <ResponsiveContainer width="100%" height="100%">
                            <PieChart>
                                <Pie
                                    data={data}
                                    cx="50%"
                                    cy="50%"
                                    innerRadius={60}
                                    outerRadius={80}
                                    fill="#8884d8"
                                    paddingAngle={5}
                                    dataKey="value"
                                >
                                    {data.map((_entry, index) => (
                                        <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                                    ))}
                                </Pie>
                                <Tooltip />
                                <Legend />
                            </PieChart>
                        </ResponsiveContainer>
                    </div>
                </div>

                <div className="space-y-6">
                    <StatsCard
                        title="Total Requests Value"
                        value="$5.2M"
                        icon={BadgeDollarSign}
                        iconColor="blue"
                    />
                    <StatsCard
                        title="Approved Allocation"
                        value="$3.8M"
                        icon={CheckCircle2}
                        iconColor="green"
                    />
                </div>
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div className="px-6 py-4 border-b border-gray-100">
                    <h2 className="text-lg font-semibold">Pending Allocations</h2>
                </div>
                <table className="w-full">
                    <thead className="bg-gray-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-gray-200">
                        {requests.map(req => (
                            <tr key={req.id}>
                                <td className="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{req.title}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-gray-500">{req.currency} {req.requested_amount}</td>
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <span className="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {req.status}
                                    </span>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-blue-600 hover:text-blue-800 cursor-pointer">
                                    Allocate
                                </td>
                            </tr>
                        ))}
                        {requests.length === 0 && (
                            <tr>
                                <td colSpan={4} className="px-6 py-8 text-center text-gray-500">No requests pending allocation</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
};

export default CapitalAllocation;
