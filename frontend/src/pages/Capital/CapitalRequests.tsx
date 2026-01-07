import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { getCapitalRequests, createCapitalRequest, addCapitalRequestWorkflowStep } from '../../services/api';
import { Plus, X, FileText, DollarSign, Activity } from 'lucide-react';
import StatusBadge from '../../components/StatusBadge';

const CapitalRequests: React.FC = () => {
    const navigate = useNavigate();
    const [requests, setRequests] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);
    const [showModal, setShowModal] = useState(false);
    const [formData, setFormData] = useState({
        title: '',
        description: '',
        requested_amount: '',
        currency: 'USD',
        category: 'CAPEX',
        rationale: ''
    });

    useEffect(() => {
        fetchRequests();
    }, []);

    const fetchRequests = async () => {
        try {
            const data = await getCapitalRequests();
            setRequests(data);
        } catch (error) {
            console.error("Error fetching requests", error);
        } finally {
            setLoading(false);
        }
    };

    const handleCreate = async (e: React.FormEvent) => {
        e.preventDefault();
        try {
            await createCapitalRequest(formData);
            setShowModal(false);
            setFormData({
                title: '',
                description: '',
                requested_amount: '',
                currency: 'USD',
                category: 'CAPEX',
                rationale: ''
            });
            fetchRequests();
        } catch (error) {
            console.error("Error creating request", error);
        }
    };

    // Quick submit from list view (optional, but keeping it for convenience)
    const handleQuickSubmit = async (e: React.MouseEvent, id: number) => {
        e.stopPropagation();
        try {
            await addCapitalRequestWorkflowStep(id, {
                step_name: 'Review',
                status: 'InProgress',
                comments: 'Submitted from list view'
            });
            fetchRequests();
        } catch (error) {
            console.error("Error submitting request", error);
        }
    };

    if (loading) return <div className="p-6">Loading...</div>;

    return (
        <div className="p-6">
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-2xl font-bold text-gray-800">Capital Requests</h1>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    <Plus size={20} /> New Request
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {requests.map((req) => (
                    <div
                        key={req.id}
                        onClick={() => navigate(`/capital/requests/${req.id}`)}
                        className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow cursor-pointer group"
                    >
                        <div className="flex justify-between items-start mb-4">
                            <div>
                                <h3 className="font-semibold text-lg text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-1" title={req.title}>{req.title}</h3>
                                <p className="text-sm text-gray-500">{req.request_number}</p>
                            </div>
                            <StatusBadge status={req.status} />
                        </div>

                        <div className="space-y-3 mb-4">
                            <div className="flex items-center text-sm text-gray-600">
                                <DollarSign size={16} className="mr-2 text-gray-400" />
                                <span className="font-medium">{req.currency} {parseFloat(req.requested_amount).toLocaleString()}</span>
                            </div>
                            <div className="flex items-center text-sm text-gray-600">
                                <Activity size={16} className="mr-2 text-gray-400" />
                                <span>{req.category}</span>
                            </div>
                            <div className="flex items-center text-sm text-gray-600">
                                <FileText size={16} className="mr-2 text-gray-400" />
                                <span className="line-clamp-2">{req.description}</span>
                            </div>
                        </div>

                        <div className="pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span className="text-xs text-gray-400">{new Date(req.created_at).toLocaleDateString()}</span>
                            {req.status === 'Draft' && (
                                <button
                                    onClick={(e) => handleQuickSubmit(e, req.id)}
                                    className="text-sm text-blue-600 hover:text-blue-800 font-medium px-3 py-1 bg-blue-50 rounded"
                                >
                                    Submit
                                </button>
                            )}
                        </div>
                    </div>
                ))}
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg" onClick={e => e.stopPropagation()}>
                        <div className="flex justify-between items-center mb-4">
                            <h2 className="text-xl font-bold">New Capital Request</h2>
                            <button onClick={() => setShowModal(false)}><X size={20} /></button>
                        </div>
                        <form onSubmit={handleCreate} className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                <input
                                    type="text"
                                    required
                                    className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                    value={formData.title}
                                    onChange={e => setFormData({ ...formData, title: e.target.value })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                                <div className="flex gap-2">
                                    <input
                                        type="number"
                                        required
                                        className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                        value={formData.requested_amount}
                                        onChange={e => setFormData({ ...formData, requested_amount: e.target.value })}
                                    />
                                    <select
                                        className="px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                        value={formData.currency}
                                        onChange={e => setFormData({ ...formData, currency: e.target.value })}
                                    >
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                    <select
                                        className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                        value={formData.category}
                                        onChange={e => setFormData({ ...formData, category: e.target.value })}
                                    >
                                        <option value="CAPEX">CAPEX</option>
                                        <option value="OPEX">OPEX</option>
                                        <option value="Mixed">Mixed</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea
                                    className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                    rows={3}
                                    value={formData.description}
                                    onChange={e => setFormData({ ...formData, description: e.target.value })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">Rationale</label>
                                <textarea
                                    className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                    rows={3}
                                    value={formData.rationale}
                                    onChange={e => setFormData({ ...formData, rationale: e.target.value })}
                                />
                            </div>
                            <div className="flex justify-end gap-3 pt-4">
                                <button
                                    type="button"
                                    onClick={() => setShowModal(false)}
                                    className="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                >
                                    Create Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
};

export default CapitalRequests;
