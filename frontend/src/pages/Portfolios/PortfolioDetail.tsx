import React, { useState, useEffect } from 'react';
import { useParams } from 'react-router-dom';
import { getPortfolio, addPortfolioAsset } from '../../services/api';
import { Plus, DollarSign } from 'lucide-react';
import StatsCard from '../../components/common/StatsCard';
import { PieChart as RePie, Pie, Cell, ResponsiveContainer, Tooltip } from 'recharts';

const COLORS = ['#0088FE', '#00C49F', '#FFBB28', '#FF8042', '#8884d8'];

const PortfolioDetail: React.FC = () => {
    const { id } = useParams<{ id: string }>();
    const [portfolio, setPortfolio] = useState<any>(null);
    const [showModal, setShowModal] = useState(false);
    const [newAsset, setNewAsset] = useState({
        asset_type: 'Equity',
        name: '',
        quantity: 0,
        acquisition_price: 0,
        current_value: 0,
        acquisition_date: new Date().toISOString().split('T')[0]
    });

    useEffect(() => {
        if (id) fetchDetails();
    }, [id]);

    const fetchDetails = async () => {
        try {
            const data = await getPortfolio(Number(id));
            setPortfolio(data);
        } catch (e) { console.error(e); }
    };

    const handleAddAsset = async () => {
        try {
            await addPortfolioAsset(Number(id), newAsset);
            setShowModal(false);
            fetchDetails();
        } catch (e) { console.error(e); }
    };

    if (!portfolio) return <div>Loading...</div>;

    const assets = portfolio.assets || [];
    const totalValue = assets.reduce((acc: number, curr: any) => acc + Number(curr.current_value), 0);

    // Group logic for pie chart could be added here
    const pieData = assets.map((a: any) => ({ name: a.name, value: Number(a.current_value) }));

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">{portfolio.name}</h1>
                    <p className="text-slate-500">{portfolio.strategy} Strategy • {portfolio.base_currency}</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition"
                >
                    <Plus size={20} className="mr-2" />
                    Add Asset
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="lg:col-span-2 space-y-6">
                    <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h3 className="text-lg font-bold text-slate-900 mb-4">Holdings</h3>
                        <table className="min-w-full divide-y divide-slate-200">
                            <thead className="bg-slate-50">
                                <tr>
                                    <th className="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Asset</th>
                                    <th className="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Type</th>
                                    <th className="px-4 py-2 text-right text-xs font-medium text-slate-500 uppercase">Qty</th>
                                    <th className="px-4 py-2 text-right text-xs font-medium text-slate-500 uppercase">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                {assets.map((asset: any) => (
                                    <tr key={asset.id} className="border-b border-slate-100">
                                        <td className="px-4 py-3 font-medium text-slate-900">{asset.name}</td>
                                        <td className="px-4 py-3 text-slate-500">{asset.asset_type}</td>
                                        <td className="px-4 py-3 text-right text-slate-700">{Number(asset.quantity)}</td>
                                        <td className="px-4 py-3 text-right font-medium text-slate-900">${Number(asset.current_value).toLocaleString()}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div className="space-y-6">
                    <StatsCard
                        title="Total Portfolio Value"
                        value={`$${totalValue.toLocaleString()}`}
                        icon={DollarSign}
                        iconColor="green"
                    />
                    <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm h-64">
                        <h3 className="text-sm font-medium text-slate-500 mb-4">Allocation</h3>
                        <ResponsiveContainer width="100%" height="100%">
                            <RePie>
                                <Pie
                                    data={pieData}
                                    cx="50%"
                                    cy="50%"
                                    innerRadius={40}
                                    outerRadius={80}
                                    fill="#8884d8"
                                    paddingAngle={5}
                                    dataKey="value"
                                >
                                    {pieData.map((_entry: any, index: number) => (
                                        <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                                    ))}
                                </Pie>
                                <Tooltip />
                            </RePie>
                        </ResponsiveContainer>
                    </div>
                </div>
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg">
                        <h2 className="text-xl font-bold mb-4">Add Asset to Portfolio</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Asset Name</label>
                                <input
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newAsset.name}
                                    onChange={(e) => setNewAsset({ ...newAsset, name: e.target.value })}
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Type</label>
                                    <select
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.asset_type}
                                        onChange={(e) => setNewAsset({ ...newAsset, asset_type: e.target.value })}
                                    >
                                        <option value="Equity">Equity</option>
                                        <option value="Bond">Bond</option>
                                        <option value="RealEstate">Real Estate</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Fund">Fund</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Quantity</label>
                                    <input
                                        type="number"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.quantity}
                                        onChange={(e) => setNewAsset({ ...newAsset, quantity: Number(e.target.value) })}
                                    />
                                </div>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Acquisition Price (Total)</label>
                                    <input
                                        type="number"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.acquisition_price}
                                        onChange={(e) => setNewAsset({ ...newAsset, acquisition_price: Number(e.target.value) })}
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Current Value (Total)</label>
                                    <input
                                        type="number"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.current_value}
                                        onChange={(e) => setNewAsset({ ...newAsset, current_value: Number(e.target.value) })}
                                    />
                                </div>
                            </div>

                            <div className="flex justify-end space-x-3 mt-6">
                                <button onClick={() => setShowModal(false)} className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                                <button onClick={handleAddAsset} className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">Add</button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default PortfolioDetail;
