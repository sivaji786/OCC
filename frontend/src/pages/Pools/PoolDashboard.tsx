import React, { useState, useEffect } from 'react';
import { getPools, createPool } from '../../services/api';
import { Plus, DollarSign, TrendingUp, RefreshCw, ChevronRight } from 'lucide-react';
import {
    BarChart,
    Bar,
    XAxis,
    YAxis,
    CartesianGrid,
    Tooltip,
    Legend,
    ResponsiveContainer,
    PieChart,
    Pie,
    Cell,
} from 'recharts';

interface Pool {
    id: number;
    name: string;
    description: string;
    source_type: string;
    currency: string;
    committed_amount: number;
    available_amount: number;
    status: string;
}

const PoolDashboard: React.FC = () => {
    const [pools, setPools] = useState<Pool[]>([]);
    const [showModal, setShowModal] = useState(false);
    const [newPool, setNewPool] = useState({
        name: '',
        description: '',
        source_type: 'InternalCash',
        currency: 'USD',
        committed_amount: 0,
        available_amount: 0,
    });

    useEffect(() => {
        fetchPools();
    }, []);

    const fetchPools = async () => {
        try {
            const data = await getPools();
            setPools(data);
        } catch (error) {
            console.error('Error fetching pools:', error);
        }
    };

    const handleCreatePool = async () => {
        try {
            await createPool({ ...newPool, available_amount: newPool.committed_amount });
            setShowModal(false);
            fetchPools();
        } catch (error) {
            console.error('Error creating pool:', error);
        }
    };

    const totalCommitted = pools.reduce((acc, pool) => acc + Number(pool.committed_amount), 0);
    const totalAvailable = pools.reduce((acc, pool) => acc + Number(pool.available_amount), 0);
    const totalDeployed = totalCommitted - totalAvailable;

    const data = [
        { name: 'Deployed', value: totalDeployed },
        { name: 'Available', value: totalAvailable },
    ];

    const COLORS = ['#8884d8', '#82ca9d'];

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Capital Pools</h1>
                    <p className="text-slate-500">Manage capital sources and availability</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition"
                >
                    <Plus size={20} className="mr-2" />
                    New Pool
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-sm font-medium text-slate-500">Total Committed</h3>
                        <div className="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <DollarSign size={20} />
                        </div>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">${totalCommitted.toLocaleString()}</p>
                </div>
                <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-sm font-medium text-slate-500">Total Available</h3>
                        <div className="p-2 bg-green-50 text-green-600 rounded-lg">
                            <RefreshCw size={20} />
                        </div>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">${totalAvailable.toLocaleString()}</p>
                </div>
                <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-sm font-medium text-slate-500">Deployment Rate</h3>
                        <div className="p-2 bg-purple-50 text-purple-600 rounded-lg">
                            <TrendingUp size={20} />
                        </div>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">
                        {totalCommitted > 0 ? ((totalDeployed / totalCommitted) * 100).toFixed(1) : 0}%
                    </p>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 className="text-lg font-bold text-slate-900 mb-6">Allocation Status</h3>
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
                                    {data.map((entry, index) => (
                                        <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                                    ))}
                                </Pie>
                                <Tooltip />
                                <Legend />
                            </PieChart>
                        </ResponsiveContainer>
                    </div>
                </div>

                <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 className="text-lg font-bold text-slate-900 mb-6">Active Pools</h3>
                    <div className="space-y-4">
                        {pools.map((pool) => (
                            <div key={pool.id} className="flex items-center justify-between p-4 border border-slate-100 rounded-lg hover:bg-slate-50 transition cursor-pointer">
                                <div>
                                    <h4 className="font-semibold text-slate-900">{pool.name}</h4>
                                    <p className="text-sm text-slate-500">{pool.source_type} • {pool.currency}</p>
                                </div>
                                <div className="text-right">
                                    <p className="font-medium text-slate-900">${Number(pool.available_amount).toLocaleString()}</p>
                                    <p className="text-xs text-slate-500">Available</p>
                                </div>
                                <ChevronRight size={18} className="text-slate-400" />
                            </div>
                        ))}
                        {pools.length === 0 && <p className="text-center text-slate-500 py-4">No active pools found.</p>}
                    </div>
                </div>
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg">
                        <h2 className="text-xl font-bold mb-4">Create New Capital Pool</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Pool Name</label>
                                <input
                                    type="text"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPool.name}
                                    onChange={(e) => setNewPool({ ...newPool, name: e.target.value })}
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Source Type</label>
                                    <select
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newPool.source_type}
                                        onChange={(e) => setNewPool({ ...newPool, source_type: e.target.value })}
                                    >
                                        <option value="InternalCash">Internal Cash</option>
                                        <option value="ExternalInjection">External Injection</option>
                                        <option value="Fund">Fund</option>
                                        <option value="CreditLine">Credit Line</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Currency</label>
                                    <select
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newPool.currency}
                                        onChange={(e) => setNewPool({ ...newPool, currency: e.target.value })}
                                    >
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Committed Amount</label>
                                <input
                                    type="number"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPool.committed_amount}
                                    onChange={(e) => setNewPool({ ...newPool, committed_amount: Number(e.target.value) })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Description</label>
                                <textarea
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    rows={3}
                                    value={newPool.description}
                                    onChange={(e) => setNewPool({ ...newPool, description: e.target.value })}
                                />
                            </div>
                            <div className="flex justify-end space-x-3 mt-6">
                                <button
                                    onClick={() => setShowModal(false)}
                                    className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={handleCreatePool}
                                    className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700"
                                >
                                    Create Pool
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default PoolDashboard;
