import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import { Plus, Edit2, Trash2, X } from 'lucide-react';
import DataTable, { type Column } from '../../components/common/DataTable';

interface Account {
    id: number;
    code: string;
    name: string;
    type: string;
    status: string;
}

const COAManager: React.FC = () => {
    const queryClient = useQueryClient();

    // Pagination State
    const [page, setPage] = useState(1);
    const [limit, setLimit] = useState(10);
    const [search, setSearch] = useState('');
    const [sortBy, setSortBy] = useState('code');
    const [sortOrder, setSortOrder] = useState<'asc' | 'desc'>('asc');

    const { data: qData, isLoading } = useQuery({
        queryKey: ['accounts', page, limit, search, sortBy, sortOrder],
        queryFn: () => api.getAccounts({ page, limit, search, sort_by: sortBy, sort_order: sortOrder })
    });

    const accounts = qData?.data || [];
    const pagination = qData?.pagination || { total_records: 0 };


    const [isModalOpen, setIsModalOpen] = useState(false);
    const [editingAccount, setEditingAccount] = useState<Account | null>(null);
    const [formData, setFormData] = useState({ code: '', name: '', type: 'Asset', status: 'Active' });

    const createMutation = useMutation({
        mutationFn: api.createAccount,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['accounts'] });
            setIsModalOpen(false);
            resetForm();
        }
    });

    const updateMutation = useMutation({
        mutationFn: (data: any) => api.updateAccount(editingAccount!.id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['accounts'] });
            setIsModalOpen(false);
            resetForm();
        }
    });

    const deleteMutation = useMutation({
        mutationFn: api.deleteAccount,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['accounts'] });
        }
    });

    const resetForm = () => {
        setFormData({ code: '', name: '', type: 'Asset', status: 'Active' });
        setEditingAccount(null);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (editingAccount) {
            updateMutation.mutate(formData);
        } else {
            createMutation.mutate(formData);
        }
    };

    const handleEdit = (acc: Account) => {
        setEditingAccount(acc);
        setFormData({ code: acc.code, name: acc.name, type: acc.type, status: acc.status });
        setIsModalOpen(true);
    };

    const handleDelete = (id: number) => {
        if (confirm('Are you sure you want to delete this account?')) {
            deleteMutation.mutate(id);
        }
    };

    const columns: Column<Account>[] = [
        { header: 'Code', accessor: 'code', sortable: true, className: 'font-medium text-gray-900' },
        { header: 'Name', accessor: 'name', sortable: true, className: 'text-gray-600' },
        {
            header: 'Type',
            accessor: (acc) => (
                <span className={`px-2 py-1 rounded text-xs font-medium border
                    ${acc.type === 'Asset' ? 'bg-green-50 text-green-700 border-green-100' :
                        acc.type === 'Liability' ? 'bg-red-50 text-red-700 border-red-100' :
                            acc.type === 'Revenue' ? 'bg-blue-50 text-blue-700 border-blue-100' :
                                'bg-yellow-50 text-yellow-700 border-yellow-100'}`}>
                    {acc.type}
                </span>
            ),
            sortable: true
        },
        {
            header: 'Status',
            accessor: (acc) => (
                <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${acc.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}`}>
                    {acc.status}
                </span>
            ),
            sortable: true
        },
        {
            header: 'Actions',
            accessor: (acc) => (
                <div className="flex justify-end gap-2">
                    <button onClick={() => handleEdit(acc)} className="text-blue-600 hover:text-blue-900 p-1 hover:bg-blue-50 rounded">
                        <Edit2 size={16} />
                    </button>
                    <button onClick={() => handleDelete(acc.id)} className="text-red-600 hover:text-red-900 p-1 hover:bg-red-50 rounded">
                        <Trash2 size={16} />
                    </button>
                </div>
            ),
            sortable: false
        }
    ];

    return (
        <div className="p-6">
            <DataTable
                title="Chart of Accounts"
                data={accounts}
                columns={columns}
                serverSide={true}
                loading={isLoading}
                totalRecords={pagination.total_records}
                onPageChange={setPage}
                onPageSizeChange={setLimit}
                onSortChange={(col, dir) => { setSortBy(col); setSortOrder(dir); }}
                onSearchChange={setSearch}
                initialPageSize={limit}
                actionButton={
                    <button
                        onClick={() => { resetForm(); setIsModalOpen(true); }}
                        className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                    >
                        <Plus size={18} /> Add Account
                    </button>
                }
            />

            {/* Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
                        <div className="flex justify-between items-center mb-6">
                            <h2 className="text-xl font-bold text-gray-800">{editingAccount ? 'Edit Account' : 'New Account'}</h2>
                            <button onClick={() => setIsModalOpen(false)} className="text-gray-400 hover:text-gray-600">
                                <X size={24} />
                            </button>
                        </div>
                        <form onSubmit={handleSubmit}>
                            <div className="space-y-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">Account Code</label>
                                    <input
                                        type="text"
                                        required
                                        className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        value={formData.code}
                                        onChange={e => setFormData({ ...formData, code: e.target.value })}
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">Account Name</label>
                                    <input
                                        type="text"
                                        required
                                        className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        value={formData.name}
                                        onChange={e => setFormData({ ...formData, name: e.target.value })}
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">Account Type</label>
                                    <select
                                        className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        value={formData.type}
                                        onChange={e => setFormData({ ...formData, type: e.target.value })}
                                    >
                                        <option value="Asset">Asset</option>
                                        <option value="Liability">Liability</option>
                                        <option value="Equity">Equity</option>
                                        <option value="Revenue">Revenue</option>
                                        <option value="Expense">Expense</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select
                                        className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        value={formData.status}
                                        onChange={e => setFormData({ ...formData, status: e.target.value })}
                                    >
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div className="mt-8 flex justify-end gap-3">
                                <button
                                    type="button"
                                    onClick={() => setIsModalOpen(false)}
                                    className="px-4 py-2 text-gray-700 font-medium hover:bg-gray-100 rounded-lg transition-colors"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    className="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors"
                                >
                                    {editingAccount ? 'Update Account' : 'Create Account'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
};
export default COAManager;
