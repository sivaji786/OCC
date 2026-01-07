import React, { useState, useEffect } from 'react';
import { getAssets, createAsset } from '../../services/api';
import StatsCard from '../../components/common/StatsCard';
import { Plus, Maximize2, RefreshCw, PenTool, ClipboardList, TrendingDown } from 'lucide-react';

interface Asset {
    id: number;
    name: string;
    asset_code: string;
    category: string;
    status: string;
    acquisition_cost: number;
    book_value?: number; // Calculated or from latest depreciation entry
}

const AssetRegister: React.FC = () => {
    const [assets, setAssets] = useState<Asset[]>([]);
    const [showModal, setShowModal] = useState(false);
    const [newAsset, setNewAsset] = useState({
        name: '',
        asset_code: '',
        category: 'Equipment',
        status: 'Active',
        acquisition_date: '',
        acquisition_cost: 0,
        currency: 'USD',
    });

    useEffect(() => {
        fetchAssets();
    }, []);

    const fetchAssets = async () => {
        try {
            const data = await getAssets();
            setAssets(data);
        } catch (error) {
            console.error('Error fetching assets:', error);
        }
    };

    const handleCreate = async () => {
        try {
            await createAsset(newAsset);
            setShowModal(false);
            fetchAssets();
        } catch (error) {
            console.error('Error creating asset:', error);
        }
    };

    const totalValue = assets.reduce((acc, asset) => acc + Number(asset.acquisition_cost), 0);

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Asset Register</h1>
                    <p className="text-slate-500">Track and manage physical and intangible assets</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition"
                >
                    <Plus size={20} className="mr-2" />
                    Add Asset
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <StatsCard
                    title="Total Asset Value"
                    value={`$${totalValue.toLocaleString()}`}
                    subtext="Based on acquisition cost"
                    icon={Maximize2}
                    iconColor="blue"
                />
                <StatsCard
                    title="Active Assets"
                    value={assets.filter(a => a.status === 'Active').length}
                    icon={RefreshCw}
                    iconColor="green"
                />
                <StatsCard
                    title="Maintenance Due"
                    value="3"
                    subtext="Assets requiring service soon"
                    icon={PenTool}
                    iconColor="yellow"
                />
            </div>

            <div className="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <table className="min-w-full divide-y divide-slate-200">
                    <thead className="bg-slate-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Asset Code</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Name</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Cost</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-slate-200">
                        {assets.map((asset) => (
                            <tr key={asset.id} className="hover:bg-slate-50 transition">
                                <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{asset.asset_code}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-700">{asset.name}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{asset.category}</td>
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <span className={`px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${asset.status === 'Active' ? 'bg-green-100 text-green-800' :
                                        asset.status === 'Maintenance' ? 'bg-yellow-100 text-yellow-800' :
                                            'bg-slate-100 text-slate-800'
                                        }`}>
                                        {asset.status}
                                    </span>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-900">${Number(asset.acquisition_cost).toLocaleString()}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-500 flex space-x-3">
                                    <button className="text-blue-600 hover:text-blue-900" title="View Details"><ClipboardList size={18} /></button>
                                    <button className="text-purple-600 hover:text-purple-900" title="Depreciation"><TrendingDown size={18} /></button>
                                </td>
                            </tr>
                        ))}
                        {assets.length === 0 && <tr><td colSpan={6} className="px-6 py-4 text-center text-slate-500">No assets found.</td></tr>}
                    </tbody>
                </table>
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg">
                        <h2 className="text-xl font-bold mb-4">Register New Asset</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Asset Name</label>
                                <input
                                    type="text"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newAsset.name}
                                    onChange={(e) => setNewAsset({ ...newAsset, name: e.target.value })}
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Asset Code</label>
                                    <input
                                        type="text"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.asset_code}
                                        onChange={(e) => setNewAsset({ ...newAsset, asset_code: e.target.value })}
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Category</label>
                                    <select
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.category}
                                        onChange={(e) => setNewAsset({ ...newAsset, category: e.target.value })}
                                    >
                                        <option value="RealEstate">Real Estate</option>
                                        <option value="Vehicle">Vehicle</option>
                                        <option value="Equipment">Equipment</option>
                                        <option value="IT">IT Hardware</option>
                                    </select>
                                </div>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Acquisition Date</label>
                                    <input
                                        type="date"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.acquisition_date}
                                        onChange={(e) => setNewAsset({ ...newAsset, acquisition_date: e.target.value })}
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Cost</label>
                                    <input
                                        type="number"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newAsset.acquisition_cost}
                                        onChange={(e) => setNewAsset({ ...newAsset, acquisition_cost: Number(e.target.value) })}
                                    />
                                </div>
                            </div>
                            <div className="flex justify-end space-x-3 mt-6">
                                <button
                                    onClick={() => setShowModal(false)}
                                    className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={handleCreate}
                                    className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700"
                                >
                                    Save Asset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default AssetRegister;
