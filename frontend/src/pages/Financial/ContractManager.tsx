import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import { Plus, FileText, Calendar, DollarSign, Search } from 'lucide-react';

const ContractManager: React.FC = () => {
    const queryClient = useQueryClient();
    const { data: contracts, isLoading } = useQuery({ queryKey: ['contracts'], queryFn: api.getContracts });

    const [isModalOpen, setIsModalOpen] = useState(false);
    const [selectedContract, setSelectedContract] = useState<any>(null);
    const [newContract, setNewContract] = useState({
        contract_number: '',
        customer_id: 1, // Mock
        contract_type: 'Fixed',
        start_date: '',
        end_date: '',
        total_value: 0,
        currency: 'USD',
        status: 'Draft'
    });

    const createMutation = useMutation({
        mutationFn: api.createContract,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['contracts'] });
            setIsModalOpen(false);
            setNewContract({
                contract_number: '',
                customer_id: 1,
                contract_type: 'Fixed',
                start_date: '',
                end_date: '',
                total_value: 0,
                currency: 'USD',
                status: 'Draft'
            });
        }
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        createMutation.mutate(newContract);
    };

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Active': return 'bg-green-100 text-green-800';
            case 'Draft': return 'bg-gray-100 text-gray-800';
            case 'Terminated': return 'bg-red-100 text-red-800';
            case 'Expired': return 'bg-yellow-100 text-yellow-800';
            default: return 'bg-blue-100 text-blue-800';
        }
    };

    return (
        <div className="p-6 space-y-6">
            <div className="flex justify-between items-center">
                <h1 className="text-2xl font-bold text-gray-800">Contract Lifecycle</h1>
                <button
                    onClick={() => setIsModalOpen(true)}
                    className="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    <Plus size={20} />
                    New Contract
                </button>
            </div>

            {/* List */}
            <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table className="min-w-full divide-y divide-gray-200">
                    <thead className="bg-gray-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contract #</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-gray-200">
                        {isLoading ? (
                            <tr><td colSpan={5} className="p-4 text-center">Loading...</td></tr>
                        ) : contracts?.map((contract: any) => (
                            <tr key={contract.id} className="hover:bg-gray-50">
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <div className="flex items-center">
                                        <FileText className="text-gray-400 mr-2" size={16} />
                                        <span className="font-medium text-gray-900">{contract.contract_number}</span>
                                    </div>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{contract.contract_type}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div className="flex flex-col">
                                        <span>Start: {contract.start_date}</span>
                                        <span className="text-xs">End: {contract.end_date}</span>
                                    </div>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {Number(contract.total_value).toLocaleString()} {contract.currency}
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusColor(contract.status)}`}>
                                        {contract.status}
                                    </span>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button
                                        onClick={() => setSelectedContract(contract)}
                                        className="text-blue-600 hover:text-blue-900"
                                    >
                                        View
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
                        <h2 className="text-xl font-bold mb-4">Create New Contract</h2>
                        <form onSubmit={handleSubmit} className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Contract Number</label>
                                <input required type="text" className="w-full border rounded p-2" value={newContract.contract_number} onChange={e => setNewContract({ ...newContract, contract_number: e.target.value })} placeholder="CTR-2025-XXX" />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Type</label>
                                <select className="w-full border rounded p-2" value={newContract.contract_type} onChange={e => setNewContract({ ...newContract, contract_type: e.target.value })}>
                                    <option value="Fixed">Fixed Price</option>
                                    <option value="TimeMaterial">Time & Material</option>
                                    <option value="Subscription">Subscription</option>
                                </select>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Start Date</label>
                                    <input required type="date" className="w-full border rounded p-2" value={newContract.start_date} onChange={e => setNewContract({ ...newContract, start_date: e.target.value })} />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">End Date</label>
                                    <input type="date" className="w-full border rounded p-2" value={newContract.end_date} onChange={e => setNewContract({ ...newContract, end_date: e.target.value })} />
                                </div>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Total Value</label>
                                    <input required type="number" className="w-full border rounded p-2" value={newContract.total_value} onChange={e => setNewContract({ ...newContract, total_value: parseFloat(e.target.value) })} />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Currency</label>
                                    <select className="w-full border rounded p-2" value={newContract.currency} onChange={e => setNewContract({ ...newContract, currency: e.target.value })}>
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>
                            <div className="flex justify-end gap-3 mt-6">
                                <button type="button" onClick={() => setIsModalOpen(false)} className="text-gray-600 hover:text-gray-800">Cancel</button>
                                <button type="submit" className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
            {/* Detail Modal */}
            {selectedContract && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl shadow-lg p-6 w-full max-w-2xl">
                        <div className="flex justify-between items-center mb-6">
                            <h2 className="text-xl font-bold">Contract Details</h2>
                            <button onClick={() => setSelectedContract(null)} className="text-gray-500 hover:text-gray-700">✕</button>
                        </div>

                        <div className="grid grid-cols-2 gap-6">
                            <div>
                                <h3 className="text-sm font-medium text-gray-500">Contract Info</h3>
                                <div className="mt-2 space-y-2">
                                    <p><span className="font-semibold">Number:</span> {selectedContract.contract_number}</p>
                                    <p><span className="font-semibold">Type:</span> {selectedContract.contract_type}</p>
                                    <p><span className="font-semibold">Status:</span>
                                        <span className={`ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusColor(selectedContract.status)}`}>
                                            {selectedContract.status}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div>
                                <h3 className="text-sm font-medium text-gray-500">Financials</h3>
                                <div className="mt-2 space-y-2">
                                    <p><span className="font-semibold">Total Value:</span> {Number(selectedContract.total_value).toLocaleString()} {selectedContract.currency}</p>
                                    <p><span className="font-semibold">Customer ID:</span> {selectedContract.customer_id}</p>
                                </div>
                            </div>
                            <div className="col-span-2">
                                <h3 className="text-sm font-medium text-gray-500">Timeline</h3>
                                <div className="mt-2 flex gap-8">
                                    <p><span className="font-semibold">Start:</span> {selectedContract.start_date}</p>
                                    <p><span className="font-semibold">End:</span> {selectedContract.end_date}</p>
                                </div>
                            </div>
                        </div>

                        <div className="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                            <button onClick={() => setSelectedContract(null)} className="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default ContractManager;
