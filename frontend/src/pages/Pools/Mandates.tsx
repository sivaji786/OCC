import React, { useState, useEffect } from 'react';
import { getPools, getPool, addMandate } from '../../services/api';
import { Plus, Target, MapPin, ShieldAlert } from 'lucide-react';

interface Mandate {
    id: number;
    pool_id: number;
    name: string;
    description: string;
    sector_focus: string; // JSON string in DB
    min_ticket_size: number;
    max_ticket_size: number;
}

interface Pool {
    id: number;
    name: string;
}

const Mandates: React.FC = () => {
    const [pools, setPools] = useState<Pool[]>([]);
    const [selectedPoolId, setSelectedPoolId] = useState<number | null>(null);
    const [mandates, setMandates] = useState<Mandate[]>([]);
    const [showModal, setShowModal] = useState(false);

    // New Mandate Form State
    const [newMandate, setNewMandate] = useState({
        name: '',
        description: '',
        sector_focus: '', // Comma separated for input
        min_ticket_size: 0,
        max_ticket_size: 0,
    });

    useEffect(() => {
        // Fetch pools
        getPools().then((data: any) => {
            // Check structure, might be data array or direct array
            const poolList = Array.isArray(data) ? data : (data.data || []);
            setPools(poolList);
            if (poolList.length > 0 && !selectedPoolId) {
                setSelectedPoolId(poolList[0].id);
            }
        });
    }, []);

    useEffect(() => {
        if (selectedPoolId) {
            fetchMandates(selectedPoolId);
        }
    }, [selectedPoolId]);

    const fetchMandates = async (poolId: number) => {
        try {
            const poolData = await getPool(poolId);
            setMandates(poolData.mandates || []);
        } catch (error) {
            console.error("Failed to fetch pool details", error);
        }
    };

    const handleAddMandate = async () => {
        if (!selectedPoolId) return;
        try {
            // Convert sector_focus string to array/json if needed by backend, 
            // but controller takes JSON(true) so it takes whatever we send.
            // Seeder uses json_encode. Let's send array.
            const payload = {
                ...newMandate,
                sector_focus: JSON.stringify(newMandate.sector_focus.split(',').map(s => s.trim()))
            };

            await addMandate(selectedPoolId, payload);
            setShowModal(false);
            setNewMandate({ name: '', description: '', sector_focus: '', min_ticket_size: 0, max_ticket_size: 0 }); // Reset
            fetchMandates(selectedPoolId); // Refresh
        } catch (error) {
            console.error('Error adding mandate:', error);
        }
    };

    const parseSectors = (jsonString: string) => {
        try {
            const parsed = JSON.parse(jsonString);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    };

    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(amount);
    };

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Investment Mandates</h1>
                    <p className="text-slate-500">Define investment criteria for capital pools</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    disabled={!selectedPoolId}
                    className={`flex items-center px-4 py-2 rounded-lg transition ${selectedPoolId ? 'bg-primary-600 text-white hover:bg-primary-700' : 'bg-slate-300 text-slate-500 cursor-not-allowed'}`}
                >
                    <Plus size={20} className="mr-2" />
                    Add Mandate
                </button>
            </div>

            <div className="flex space-x-4 mb-6 overflow-x-auto pb-2">
                {pools.map(pool => (
                    <button
                        key={pool.id}
                        onClick={() => setSelectedPoolId(pool.id)}
                        className={`px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap ${selectedPoolId === pool.id
                            ? 'bg-primary-100 text-primary-700 border border-primary-200'
                            : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'
                            }`}
                    >
                        {pool.name}
                    </button>
                ))}
            </div>

            {!selectedPoolId ? (
                <div className="text-center py-12 bg-white rounded-xl border border-dashed border-slate-300">
                    <Target className="mx-auto h-12 w-12 text-slate-400 mb-4" />
                    <h3 className="text-lg font-medium text-slate-900">Select a Pool</h3>
                    <p className="text-slate-500 mt-1">Select a capital pool to view its investment mandates</p>
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {mandates.length === 0 ? (
                        <div className="col-span-full text-center py-8 text-slate-500">No mandates defined for this pool.</div>
                    ) : (
                        mandates.map(mandate => (
                            <div key={mandate.id} className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                                <div className="flex justify-between items-start mb-4">
                                    <div className="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                        <Target size={20} />
                                    </div>
                                    <span className="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-medium">Active</span>
                                </div>
                                <h3 className="font-bold text-lg text-slate-900 mb-2">{mandate.name}</h3>
                                <p className="text-sm text-slate-500 mb-4">{mandate.description}</p>

                                <div className="space-y-3 pt-3 border-t border-slate-100">
                                    <div className="flex items-start text-sm text-slate-600">
                                        <ShieldAlert size={16} className="mr-2 mt-0.5 text-slate-400" />
                                        <div>
                                            <span className="font-semibold block text-xs uppercase text-slate-400">Ticket Size</span>
                                            <span>{formatCurrency(Number(mandate.min_ticket_size))} - {formatCurrency(Number(mandate.max_ticket_size))}</span>
                                        </div>
                                    </div>
                                    <div className="flex items-start text-sm text-slate-600">
                                        <MapPin size={16} className="mr-2 mt-0.5 text-slate-400" />
                                        <div>
                                            <span className="font-semibold block text-xs uppercase text-slate-400">Sector Focus</span>
                                            <div className="flex flex-wrap gap-1 mt-1">
                                                {parseSectors(mandate.sector_focus).map((sector: string, i: number) => (
                                                    <span key={i} className="px-1.5 py-0.5 bg-slate-100 rounded text-xs text-slate-700">{sector}</span>
                                                ))}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))
                    )}
                </div>
            )}

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg">
                        <h2 className="text-xl font-bold mb-4">Add Mandate</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Mandate Name</label>
                                <input
                                    type="text"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newMandate.name}
                                    onChange={(e) => setNewMandate({ ...newMandate, name: e.target.value })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Description</label>
                                <textarea
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    rows={3}
                                    value={newMandate.description}
                                    onChange={(e) => setNewMandate({ ...newMandate, description: e.target.value })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Sector Focus (comma separated)</label>
                                <input
                                    type="text"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    placeholder="e.g. SaaS, FinTech, AI"
                                    value={newMandate.sector_focus}
                                    onChange={(e) => setNewMandate({ ...newMandate, sector_focus: e.target.value })}
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Min Ticket</label>
                                    <input
                                        type="number"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newMandate.min_ticket_size}
                                        onChange={(e) => setNewMandate({ ...newMandate, min_ticket_size: Number(e.target.value) })}
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Max Ticket</label>
                                    <input
                                        type="number"
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                        value={newMandate.max_ticket_size}
                                        onChange={(e) => setNewMandate({ ...newMandate, max_ticket_size: Number(e.target.value) })}
                                    />
                                </div>
                            </div>

                            <div className="flex justify-end space-x-3 mt-6">
                                <button onClick={() => setShowModal(false)} className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                                <button onClick={handleAddMandate} className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default Mandates;
