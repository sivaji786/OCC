import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import { Plus, Check, ArrowLeft, Trash2 } from 'lucide-react';
import DataTable, { type Column } from '../../components/common/DataTable';

const JournalManager: React.FC = () => {
    const queryClient = useQueryClient();

    // Pagination State
    const [page, setPage] = useState(1);
    const [limit, setLimit] = useState(10);
    const [search, setSearch] = useState('');
    const [sortBy, setSortBy] = useState('date');
    const [sortOrder, setSortOrder] = useState<'asc' | 'desc'>('desc');

    const { data, isLoading } = useQuery({
        queryKey: ['journals', page, limit, search, sortBy, sortOrder],
        queryFn: () => api.getJournals({ page, limit, search, sort_by: sortBy, sort_order: sortOrder })
    });

    const journals = data?.data || [];
    const pagination = data?.pagination || { total_records: 0 };

    const { data: accounts } = useQuery({ queryKey: ['accounts'], queryFn: () => api.getAccounts().then(res => res.data || res) });

    // View State: 'list' | 'create'
    const [view, setView] = useState('list');

    // ... (keep existing form state and mutations) ...
    // Form State
    const [header, setHeader] = useState({ date: new Date().toISOString().split('T')[0], description: '', reference: '' });
    const [lines, setLines] = useState([
        { account_id: '', description: '', debit_amount: 0, credit_amount: 0 },
        { account_id: '', description: '', debit_amount: 0, credit_amount: 0 }
    ]);

    const createMutation = useMutation({
        mutationFn: api.createJournal, // Expects { journal: {}, lines: [] }
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['journals'] });
            setView('list');
            resetForm();
        }
    });

    const postMutation = useMutation({
        mutationFn: api.postJournal,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['journals'] });
        }
    });

    const resetForm = () => {
        setHeader({ date: new Date().toISOString().split('T')[0], description: '', reference: '' });
        setLines([
            { account_id: '', description: '', debit_amount: 0, credit_amount: 0 },
            { account_id: '', description: '', debit_amount: 0, credit_amount: 0 }
        ]);
    };

    const addLine = () => {
        setLines([...lines, { account_id: '', description: '', debit_amount: 0, credit_amount: 0 }]);
    };

    const removeLine = (index: number) => {
        const newLines = [...lines];
        newLines.splice(index, 1);
        setLines(newLines);
    };

    const updateLine = (index: number, field: string, value: any) => {
        const newLines = [...lines];
        newLines[index] = { ...newLines[index], [field]: value };
        setLines(newLines);
    };

    const totalDebit = lines.reduce((sum, line) => sum + Number(line.debit_amount || 0), 0);
    const totalCredit = lines.reduce((sum, line) => sum + Number(line.credit_amount || 0), 0);
    const isBalanced = Math.abs(totalDebit - totalCredit) < 0.01;

    const handleSubmit = () => {
        if (!isBalanced) {
            alert('Journal is not balanced!');
            return;
        }
        if (totalDebit === 0) {
            alert('Journal must have amounts.');
            return;
        }

        const payload = {
            journal: {
                journal_number: 'JRN-' + Date.now(), // Client-side gen for now
                date: header.date,
                description: header.description,
                reference: header.reference,
                status: 'Draft'
            },
            lines: lines.map(l => ({
                account_id: Number(l.account_id),
                description: l.description || header.description,
                debit_amount: Number(l.debit_amount || 0),
                credit_amount: Number(l.credit_amount || 0)
            }))
        };
        createMutation.mutate(payload);
    };

    if (view === 'create') {
        return (
            <div className="p-6">
                <div className="flex items-center gap-4 mb-6">
                    <button onClick={() => setView('list')} className="text-gray-500 hover:text-gray-700">
                        <ArrowLeft size={24} />
                    </button>
                    <h1 className="text-2xl font-bold text-gray-800">New Journal Entry</h1>
                </div>

                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">Date</label>
                            <input
                                type="date"
                                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                value={header.date}
                                onChange={e => setHeader({ ...header, date: e.target.value })}
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">Reference</label>
                            <input
                                type="text"
                                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                value={header.reference}
                                onChange={e => setHeader({ ...header, reference: e.target.value })}
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <input
                                type="text"
                                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                value={header.description}
                                onChange={e => setHeader({ ...header, description: e.target.value })}
                            />
                        </div>
                    </div>

                    <div className="mb-6">
                        <table className="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th className="px-4 py-2 text-left text-xs font-semibold text-gray-500">Account</th>
                                    <th className="px-4 py-2 text-left text-xs font-semibold text-gray-500">Description</th>
                                    <th className="px-4 py-2 text-right text-xs font-semibold text-gray-500">Debit</th>
                                    <th className="px-4 py-2 text-right text-xs font-semibold text-gray-500">Credit</th>
                                    <th className="px-4 py-2 w-10"></th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200">
                                {lines.map((line, idx) => (
                                    <tr key={idx}>
                                        <td className="px-4 py-2">
                                            <select
                                                className="w-full px-2 py-1 border border-gray-300 rounded text-sm"
                                                value={line.account_id}
                                                onChange={e => updateLine(idx, 'account_id', e.target.value)}
                                            >
                                                <option value="">Select Account</option>
                                                {accounts?.map((acc: any) => (
                                                    <option key={acc.id} value={acc.id}>{acc.code} - {acc.name}</option>
                                                ))}
                                            </select>
                                        </td>
                                        <td className="px-4 py-2">
                                            <input
                                                type="text"
                                                className="w-full px-2 py-1 border border-gray-300 rounded text-sm"
                                                value={line.description}
                                                onChange={e => updateLine(idx, 'description', e.target.value)}
                                                placeholder={header.description}
                                            />
                                        </td>
                                        <td className="px-4 py-2">
                                            <input
                                                type="number"
                                                className="w-full px-2 py-1 border border-gray-300 rounded text-sm text-right"
                                                value={line.debit_amount}
                                                onChange={e => updateLine(idx, 'debit_amount', e.target.value)}
                                                onFocus={e => e.target.select()}
                                            />
                                        </td>
                                        <td className="px-4 py-2">
                                            <input
                                                type="number"
                                                className="w-full px-2 py-1 border border-gray-300 rounded text-sm text-right"
                                                value={line.credit_amount}
                                                onChange={e => updateLine(idx, 'credit_amount', e.target.value)}
                                                onFocus={e => e.target.select()}
                                            />
                                        </td>
                                        <td className="px-4 py-2 text-center">
                                            <button onClick={() => removeLine(idx)} className="text-red-400 hover:text-red-600">
                                                <Trash2 size={16} />
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                            <tfoot className="bg-gray-50 font-semibold">
                                <tr>
                                    <td colSpan={2} className="px-4 py-2 text-right">Totals:</td>
                                    <td className="px-4 py-2 text-right text-gray-900">{totalDebit.toFixed(2)}</td>
                                    <td className="px-4 py-2 text-right text-gray-900">{totalCredit.toFixed(2)}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                        <button onClick={addLine} className="mt-2 text-sm text-blue-600 hover:text-blue-800 font-medium">
                            + Add Line
                        </button>
                    </div>

                    <div className="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button onClick={() => setView('list')} className="px-4 py-2 text-gray-700 font-medium hover:bg-gray-100 rounded-lg">
                            Cancel
                        </button>
                        <button
                            onClick={handleSubmit}
                            disabled={!isBalanced || totalDebit === 0}
                            className={`px-4 py-2 text-white font-medium rounded-lg transition-colors flex items-center gap-2
                                ${!isBalanced || totalDebit === 0 ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'}`}
                        >
                            <Check size={18} /> Create Journal
                        </button>
                    </div>
                </div>
            </div>
        );
    }

    // Columns Definition
    const columns: Column<any>[] = [
        { header: 'Journal #', accessor: 'journal_number', sortable: true, className: 'font-medium text-gray-900' },
        { header: 'Date', accessor: 'date', sortable: true, className: 'text-gray-600' },
        { header: 'Description', accessor: 'description', sortable: true, className: 'text-gray-600' },
        { header: 'Reference', accessor: 'reference', sortable: true, className: 'text-gray-600' },
        {
            header: 'Total Amount',
            accessor: (row: any) => `${row.total_amount ? Number(row.total_amount).toLocaleString() : '0.00'}`,
            sortable: true,
            className: 'text-right font-mono'
        },
        {
            header: 'Status',
            accessor: (row: any) => (
                <span className={`px-2 py-1 rounded-full text-xs font-semibold 
                    ${row.status === 'Posted' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}`}>
                    {row.status}
                </span>
            ),
            sortable: true
        },
        {
            header: 'Actions',
            accessor: (row: any) => (
                <div className="text-right">
                    {row.status !== 'Posted' && (
                        <button
                            onClick={() => postMutation.mutate(row.id)}
                            className="text-blue-600 hover:text-blue-900 font-medium text-xs uppercase"
                        >
                            Post
                        </button>
                    )}
                </div>
            ),
            sortable: false
        }
    ];

    // List View
    return (
        <div className="p-6">
            <DataTable
                title="Journal Entries"
                data={journals}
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
                        onClick={() => setView('create')}
                        className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                    >
                        <Plus size={18} /> New Journal
                    </button>
                }
            />
        </div>
    );
};
export default JournalManager;
