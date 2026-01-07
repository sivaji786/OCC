import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import { Plus, Check, X, Building, DollarSign, ShoppingCart, MoreHorizontal } from 'lucide-react';

const CostManager: React.FC = () => {
    const queryClient = useQueryClient();
    const [activeTab, setActiveTab] = useState<'cost-centers' | 'expenses' | 'procurement'>('cost-centers');

    // Modal States
    const [showCCModal, setShowCCModal] = useState(false);
    const [showExpModal, setShowExpModal] = useState(false);
    const [showProcModal, setShowProcModal] = useState(false);

    // Form Data States
    const [ccForm, setCcForm] = useState({ code: '', name: '', description: '', type: 'Overhead' });
    const [expForm, setExpForm] = useState({ cost_center_id: '', category: 'Maintenance', description: '', amount: '', incurred_date: new Date().toISOString().split('T')[0] });
    const [procForm, setProcForm] = useState({ requester_id: 1, description: '', estimated_amount: '' }); // Requester ID hardcoded to 1 for now

    // Queries
    const { data: costCenters, isLoading: loadingCC } = useQuery({ queryKey: ['cost-centers'], queryFn: api.getCostCenters });
    const { data: expenses, isLoading: loadingExp } = useQuery({ queryKey: ['expenses'], queryFn: api.getExpenses });
    const { data: procurementRequests, isLoading: loadingProc } = useQuery({ queryKey: ['procurement-requests'], queryFn: api.getProcurementRequests });

    // Mutations
    const createCCMutation = useMutation({
        mutationFn: api.createCostCenter,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['cost-centers'] });
            setShowCCModal(false);
            setCcForm({ code: '', name: '', description: '', type: 'Overhead' });
        }
    });

    const createExpMutation = useMutation({
        mutationFn: api.createExpense,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['expenses'] });
            setShowExpModal(false);
            setExpForm({ cost_center_id: '', category: 'Maintenance', description: '', amount: '', incurred_date: new Date().toISOString().split('T')[0] });
        }
    });

    const createProcMutation = useMutation({
        mutationFn: api.createProcurementRequest,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['procurement-requests'] });
            setShowProcModal(false);
            setProcForm({ requester_id: 1, description: '', estimated_amount: '' });
        }
    });

    const updateProcStatusMutation = useMutation({
        mutationFn: ({ id, status }: { id: number, status: string }) => api.updateProcurementRequestStatus(id, status),
        onSuccess: () => queryClient.invalidateQueries({ queryKey: ['procurement-requests'] })
    });

    // Handlers
    const handleCCSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        createCCMutation.mutate(ccForm);
    };

    const handleExpSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        createExpMutation.mutate(expForm);
    };

    const handleProcSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        createProcMutation.mutate(procForm);
    };

    return (
        <div className="p-6 bg-gray-50 min-h-screen">
            <div className="mb-8">
                <h1 className="text-3xl font-bold text-gray-900">Cost Control</h1>
                <p className="mt-2 text-sm text-gray-600">Manage cost centers, track expenses, and handle procurement requests.</p>
            </div>

            {/* Tabs */}
            <div className="flex space-x-4 mb-6 border-b border-gray-200">
                <button
                    onClick={() => setActiveTab('cost-centers')}
                    className={`pb-4 px-4 flex items-center space-x-2 font-medium text-sm transition-colors duration-200 ${activeTab === 'cost-centers' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}`}
                >
                    <Building size={16} />
                    <span>Cost Centers</span>
                </button>
                <button
                    onClick={() => setActiveTab('expenses')}
                    className={`pb-4 px-4 flex items-center space-x-2 font-medium text-sm transition-colors duration-200 ${activeTab === 'expenses' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}`}
                >
                    <DollarSign size={16} />
                    <span>Expenses</span>
                </button>
                <button
                    onClick={() => setActiveTab('procurement')}
                    className={`pb-4 px-4 flex items-center space-x-2 font-medium text-sm transition-colors duration-200 ${activeTab === 'procurement' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}`}
                >
                    <ShoppingCart size={16} />
                    <span>Procurement</span>
                </button>
            </div>

            {/* Content */}
            {activeTab === 'cost-centers' && (
                <div>
                    <div className="flex justify-between items-center mb-4">
                        <h2 className="text-xl font-semibold text-gray-800">Cost Centers</h2>
                        <button onClick={() => setShowCCModal(true)} className="flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            <Plus size={16} className="mr-2" /> New Cost Center
                        </button>
                    </div>
                    {loadingCC ? <div>Loading...</div> : (
                        <div className="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                            <table className="min-w-full divide-y divide-gray-200">
                                <thead className="bg-gray-50">
                                    <tr>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody className="bg-white divide-y divide-gray-200">
                                    {costCenters?.map((cc: any) => (
                                        <tr key={cc.id} className="hover:bg-gray-50">
                                            <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{cc.code}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{cc.name}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <span className="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{cc.type}</span>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{cc.description}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${cc.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>{cc.status}</span>
                                            </td>
                                        </tr>
                                    ))}
                                    {costCenters?.length === 0 && <tr><td colSpan={5} className="px-6 py-4 text-center text-gray-500">No cost centers found.</td></tr>}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            )}

            {activeTab === 'expenses' && (
                <div>
                    <div className="flex justify-between items-center mb-4">
                        <h2 className="text-xl font-semibold text-gray-800">Expenses</h2>
                        <button onClick={() => setShowExpModal(true)} className="flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            <Plus size={16} className="mr-2" /> Record Expense
                        </button>
                    </div>
                    {loadingExp ? <div>Loading...</div> : (
                        <div className="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                            <table className="min-w-full divide-y divide-gray-200">
                                <thead className="bg-gray-50">
                                    <tr>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody className="bg-white divide-y divide-gray-200">
                                    {expenses?.map((e: any) => (
                                        <tr key={e.id} className="hover:bg-gray-50">
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{e.incurred_date}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{e.category}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{e.description}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">{e.currency} {Number(e.amount).toLocaleString()}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm">
                                                <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    ${e.status === 'Posted' ? 'bg-green-100 text-green-800' :
                                                        e.status === 'Pending Approval' ? 'bg-amber-100 text-amber-800' :
                                                            e.status === 'Draft' ? 'bg-gray-100 text-gray-800' :
                                                                e.status === 'Approved' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800'}`}>
                                                    {e.status}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-right">
                                                {e.status === 'Pending Approval' && (
                                                    <button onClick={() => alert('Approval logic mock')} className="text-emerald-600 hover:text-emerald-900 mr-3 font-bold">Approve</button>
                                                )}
                                                <button className="text-gray-400 hover:text-gray-600">
                                                    <MoreHorizontal size={16} />
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                    {expenses?.length === 0 && <tr><td colSpan={5} className="px-6 py-4 text-center text-gray-500">No expenses found.</td></tr>}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            )}

            {activeTab === 'procurement' && (
                <div>
                    <div className="flex justify-between items-center mb-4">
                        <h2 className="text-xl font-semibold text-gray-800">Procurement Requests</h2>
                        <button onClick={() => setShowProcModal(true)} className="flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            <Plus size={16} className="mr-2" /> New Request
                        </button>
                    </div>
                    {loadingProc ? <div>Loading...</div> : (
                        <div className="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                            <table className="min-w-full divide-y divide-gray-200">
                                <thead className="bg-gray-50">
                                    <tr>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Est. Amount</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody className="bg-white divide-y divide-gray-200">
                                    {procurementRequests?.map((p: any) => (
                                        <tr key={p.id} className="hover:bg-gray-50">
                                            <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{p.description}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">${Number(p.estimated_amount).toLocaleString()}</td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm">
                                                <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    ${p.status === 'Received' || p.status === 'Closed' ? 'bg-green-100 text-green-800' :
                                                        p.status === 'Draft' ? 'bg-gray-100 text-gray-800' :
                                                            'bg-yellow-100 text-yellow-800'}`}>
                                                    {p.status}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500 space-x-2">
                                                {p.status === 'Draft' && (
                                                    <button onClick={() => updateProcStatusMutation.mutate({ id: p.id, status: 'Submitted' })} className="text-indigo-600 hover:text-indigo-900 text-xs font-medium">Submit</button>
                                                )}
                                                {p.status === 'Submitted' && (
                                                    <>
                                                        <button onClick={() => updateProcStatusMutation.mutate({ id: p.id, status: 'Approved' })} className="text-green-600 hover:text-green-900 text-xs font-medium">Approve</button>
                                                        <button onClick={() => updateProcStatusMutation.mutate({ id: p.id, status: 'Rejected' })} className="text-red-600 hover:text-red-900 text-xs font-medium">Reject</button>
                                                    </>
                                                )}
                                                {p.status === 'Approved' && (
                                                    <button onClick={() => updateProcStatusMutation.mutate({ id: p.id, status: 'Ordered' })} className="text-blue-600 hover:text-blue-900 text-xs font-medium">Mark Ordered</button>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                    {procurementRequests?.length === 0 && <tr><td colSpan={4} className="px-6 py-4 text-center text-gray-500">No procurement requests found.</td></tr>}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            )}

            {/* Modals */}
            {showCCModal && (
                <div className="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center">
                    <div className="bg-white p-6 rounded-lg shadow-xl w-96">
                        <h3 className="text-lg font-bold mb-4">Create Cost Center</h3>
                        <form onSubmit={handleCCSubmit}>
                            <div className="space-y-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Code</label>
                                    <input type="text" value={ccForm.code} onChange={e => setCcForm({ ...ccForm, code: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Name</label>
                                    <input type="text" value={ccForm.name} onChange={e => setCcForm({ ...ccForm, name: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Type</label>
                                    <select value={ccForm.type} onChange={e => setCcForm({ ...ccForm, type: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                        <option value="Overhead">Overhead</option>
                                        <option value="HumanCapital">Human Capital</option>
                                        <option value="Operations">Operations</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea value={ccForm.description} onChange={e => setCcForm({ ...ccForm, description: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" />
                                </div>
                                <div className="flex justify-end space-x-2 pt-4">
                                    <button type="button" onClick={() => setShowCCModal(false)} className="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">Cancel</button>
                                    <button type="submit" disabled={createCCMutation.isPending} className="px-4 py-2 text-sm text-white bg-indigo-600 rounded-md hover:bg-indigo-700">Create</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {showExpModal && (
                <div className="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center">
                    <div className="bg-white p-6 rounded-lg shadow-xl w-96">
                        <h3 className="text-lg font-bold mb-4">Record Expense</h3>
                        <form onSubmit={handleExpSubmit}>
                            <div className="space-y-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Cost Center</label>
                                    <select value={expForm.cost_center_id} onChange={e => setExpForm({ ...expForm, cost_center_id: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required>
                                        <option value="">Select Cost Center</option>
                                        {costCenters?.map((cc: any) => (
                                            <option key={cc.id} value={cc.id}>{cc.name}</option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Category</label>
                                    <select value={expForm.category} onChange={e => setExpForm({ ...expForm, category: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                        <option value="Maintenance">Maintenance</option>
                                        <option value="Salary">Salary</option>
                                        <option value="Benefit">Benefit</option>
                                        <option value="VendorPayment">Vendor Payment</option>
                                        <option value="OtherOpEx">Other OpEx</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Description</label>
                                    <input type="text" value={expForm.description} onChange={e => setExpForm({ ...expForm, description: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Amount</label>
                                    <input type="number" step="0.01" value={expForm.amount} onChange={e => setExpForm({ ...expForm, amount: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Date</label>
                                    <input type="date" value={expForm.incurred_date} onChange={e => setExpForm({ ...expForm, incurred_date: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required />
                                </div>
                                <div className="flex justify-end space-x-2 pt-4">
                                    <button type="button" onClick={() => setShowExpModal(false)} className="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">Cancel</button>
                                    <button type="submit" disabled={createExpMutation.isPending} className="px-4 py-2 text-sm text-white bg-indigo-600 rounded-md hover:bg-indigo-700">Record</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {showProcModal && (
                <div className="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center">
                    <div className="bg-white p-6 rounded-lg shadow-xl w-96">
                        <h3 className="text-lg font-bold mb-4">New Procurement Request</h3>
                        <form onSubmit={handleProcSubmit}>
                            <div className="space-y-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea value={procForm.description} onChange={e => setProcForm({ ...procForm, description: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required rows={3} />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Estimated Amount</label>
                                    <input type="number" step="0.01" value={procForm.estimated_amount} onChange={e => setProcForm({ ...procForm, estimated_amount: e.target.value })} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required />
                                </div>
                                <div className="flex justify-end space-x-2 pt-4">
                                    <button type="button" onClick={() => setShowProcModal(false)} className="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">Cancel</button>
                                    <button type="submit" disabled={createProcMutation.isPending} className="px-4 py-2 text-sm text-white bg-indigo-600 rounded-md hover:bg-indigo-700">Submit Request</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
};
export default CostManager;
