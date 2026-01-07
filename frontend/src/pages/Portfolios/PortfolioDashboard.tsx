import React, { useState, useEffect } from 'react';
import { getPortfolios, createPortfolio } from '../../services/api';
import { Plus, Briefcase, TrendingUp, PieChart } from 'lucide-react';
import { useNavigate } from 'react-router-dom';

const PortfolioDashboard: React.FC = () => {
    const [portfolios, setPortfolios] = useState<any[]>([]);
    const [showModal, setShowModal] = useState(false);
    const [newPortfolio, setNewPortfolio] = useState({
        name: '',
        description: '',
        strategy: 'Growth',
        benchmark: 'S&P500',
        base_currency: 'USD',
    });
    const navigate = useNavigate();

    useEffect(() => {
        fetchPortfolios();
    }, []);

    const fetchPortfolios = async () => {
        try {
            const data = await getPortfolios();
            setPortfolios(data);
        } catch (e) { console.error(e); }
    };

    const handleCreate = async () => {
        try {
            await createPortfolio(newPortfolio);
            setShowModal(false);
            fetchPortfolios();
        } catch (e) { console.error(e); }
    };

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Portfolio Management</h1>
                    <p className="text-slate-500">Overview of active investment portfolios</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition"
                >
                    <Plus size={20} className="mr-2" />
                    Create Portfolio
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {portfolios.map(item => (
                    <div key={item.id} className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition cursor-pointer" onClick={() => navigate(`/portfolios/${item.id}`)}>
                        <div className="flex justify-between items-start mb-4">
                            <div className="p-3 bg-indigo-50 text-indigo-600 rounded-lg">
                                <Briefcase size={24} />
                            </div>
                            <span className={`px-2 py-1 rounded-full text-xs font-semibold ${item.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700'}`}>
                                {item.status}
                            </span>
                        </div>
                        <h3 className="text-xl font-bold text-slate-900 mb-2">{item.name}</h3>
                        <p className="text-sm text-slate-500 mb-4 line-clamp-2">{item.description}</p>
                        <div className="flex justify-between items-center text-sm text-slate-600">
                            <div className="flex items-center">
                                <TrendingUp size={16} className="mr-1" />
                                <span>{item.strategy}</span>
                            </div>
                            <div className="flex items-center">
                                <PieChart size={16} className="mr-1" />
                                <span>{item.base_currency}</span>
                            </div>
                        </div>
                    </div>
                ))}
                {/* Demo Card if empty */}
                {portfolios.length === 0 && (
                    <div className="col-span-3 text-center py-12 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                        <Briefcase className="mx-auto h-12 w-12 text-slate-300 mb-4" />
                        <h3 className="text-lg font-medium text-slate-900">No Portfolios Yet</h3>
                        <p className="text-slate-500">Create your first investment portfolio to get started.</p>
                    </div>
                )}
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg">
                        <h2 className="text-xl font-bold mb-4">Create Portfolio</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Name</label>
                                <input
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPortfolio.name}
                                    onChange={(e) => setNewPortfolio({ ...newPortfolio, name: e.target.value })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Strategy</label>
                                <select
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPortfolio.strategy}
                                    onChange={(e) => setNewPortfolio({ ...newPortfolio, strategy: e.target.value })}
                                >
                                    <option value="Growth">Growth</option>
                                    <option value="Income">Income</option>
                                    <option value="Balanced">Balanced</option>
                                    <option value="Aggressive">Aggressive</option>
                                </select>
                            </div>
                            <div className="flex justify-end space-x-3 mt-6">
                                <button onClick={() => setShowModal(false)} className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                                <button onClick={handleCreate} className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">Create</button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default PortfolioDashboard;
