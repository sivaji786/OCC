import React from 'react';
import { useQuery, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import { FileText, Calendar, CheckCircle, Clock, AlertCircle } from 'lucide-react';

const InvoiceManager: React.FC = () => {
    const queryClient = useQueryClient();
    const { data: invoices, isLoading } = useQuery({ queryKey: ['invoices'], queryFn: api.getInvoices });
    const [selectedInvoice, setSelectedInvoice] = React.useState<any>(null);

    const handleStatusChange = async (id: number, status: string) => {
        try {
            await api.updateInvoiceStatus(id, status);
            queryClient.invalidateQueries({ queryKey: ['invoices'] });
            // Update local state if modal is open
            if (selectedInvoice && selectedInvoice.id === id) {
                setSelectedInvoice({ ...selectedInvoice, status });
            }
        } catch (error) {
            console.error('Failed to update status', error);
            alert('Failed to update status');
        }
    };

    const getStatusBadge = (status: string) => {
        let color = 'bg-gray-100 text-gray-800';
        let icon = <Clock size={14} className="mr-1" />;

        switch (status) {
            case 'Paid':
                color = 'bg-green-100 text-green-800';
                icon = <CheckCircle size={14} className="mr-1" />;
                break;
            case 'Overdue':
                color = 'bg-red-100 text-red-800';
                icon = <AlertCircle size={14} className="mr-1" />;
                break;
            case 'Issued':
                color = 'bg-blue-100 text-blue-800';
                break;
        }

        return (
            <span className={`flex items-center px-2 py-0.5 rounded-full text-xs font-medium ${color}`}>
                {icon}
                {status}
            </span>
        );
    };

    const handleDownload = async (id: number) => {
        try {
            await api.downloadInvoice(id);
        } catch (error) {
            console.error('Download failed', error);
            alert('Failed to download invoice');
        }
    };

    if (isLoading) return <div className="p-6">Loading invoices...</div>;

    return (
        <div className="p-6 space-y-6">
            <h1 className="text-2xl font-bold text-gray-800">Invoices & Billing</h1>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {invoices?.map((inv: any) => (
                    <div key={inv.id} className="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                        <div className="flex justify-between items-start mb-4">
                            <div className="flex items-center gap-2">
                                <div className="p-2 bg-blue-50 rounded-lg">
                                    <FileText className="text-blue-600" size={20} />
                                </div>
                                <div>
                                    <h3 className="font-bold text-gray-900">{inv.invoice_number}</h3>
                                    <p className="text-xs text-gray-500">Contract ID: {inv.contract_id}</p>
                                </div>
                            </div>
                            {getStatusBadge(inv.status)}
                        </div>

                        <div className="space-y-2 mb-4">
                            <div className="flex justify-between text-sm">
                                <span className="text-gray-500">Amount</span>
                                <span className="font-bold text-gray-900">${Number(inv.amount).toLocaleString()}</span>
                            </div>
                            <div className="flex justify-between text-sm">
                                <span className="text-gray-500">Issue Date</span>
                                <span>{inv.issue_date}</span>
                            </div>
                            <div className="flex justify-between text-sm">
                                <span className="text-gray-500">Due Date</span>
                                <span className={inv.status === 'Overdue' ? 'text-red-600 font-medium' : ''}>{inv.due_date}</span>
                            </div>
                        </div>

                        <div className="pt-4 border-t border-gray-50 flex justify-end gap-2">
                            <button
                                onClick={() => setSelectedInvoice(inv)}
                                className="text-sm text-gray-600 hover:text-gray-900"
                            >
                                View Details
                            </button>
                            <button
                                onClick={() => handleDownload(inv.id)}
                                className="text-sm text-blue-600 hover:text-blue-700 font-medium"
                            >
                                Download PDF
                            </button>
                        </div>
                    </div>
                ))}
            </div>

            {/* Detail Modal */}
            {selectedInvoice && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl shadow-lg p-6 w-full max-w-lg">
                        <div className="flex justify-between items-center mb-6">
                            <h2 className="text-xl font-bold">Invoice Details</h2>
                            <button onClick={() => setSelectedInvoice(null)} className="text-gray-500 hover:text-gray-700">✕</button>
                        </div>

                        <div className="space-y-4">
                            <div className="flex justify-between border-b pb-4">
                                <div>
                                    <p className="text-sm text-gray-500">Invoice Number</p>
                                    <p className="font-bold">{selectedInvoice.invoice_number}</p>
                                </div>
                                <div className="text-right">
                                    <p className="text-sm text-gray-500">Status</p>
                                    {getStatusBadge(selectedInvoice.status)}
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <p className="text-sm text-gray-500">Issue Date</p>
                                    <p className="font-medium">{selectedInvoice.issue_date}</p>
                                </div>
                                <div>
                                    <p className="text-sm text-gray-500">Due Date</p>
                                    <p className="font-medium">{selectedInvoice.due_date}</p>
                                </div>
                            </div>

                            <div className="bg-gray-50 p-4 rounded-lg">
                                <div className="flex justify-between items-center">
                                    <span className="font-medium">Total Amount</span>
                                    <span className="text-lg font-bold text-blue-600">
                                        ${Number(selectedInvoice.amount).toLocaleString()} {selectedInvoice.currency}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div className="mt-6 flex justify-between items-center pt-4 border-t border-gray-100">
                            <div className="flex gap-2">
                                {selectedInvoice.status !== 'Paid' && selectedInvoice.status !== 'Cancelled' && (
                                    <>
                                        {selectedInvoice.status !== 'Issued' && (
                                            <button
                                                onClick={() => handleStatusChange(selectedInvoice.id, 'Issued')}
                                                className="px-3 py-1.5 text-xs font-medium bg-blue-100 text-blue-700 rounded hover:bg-blue-200"
                                            >
                                                Mark Issued
                                            </button>
                                        )}
                                        <button
                                            onClick={() => handleStatusChange(selectedInvoice.id, 'Paid')}
                                            className="px-3 py-1.5 text-xs font-medium bg-green-100 text-green-700 rounded hover:bg-green-200"
                                        >
                                            Mark Paid
                                        </button>
                                        <button
                                            onClick={() => handleStatusChange(selectedInvoice.id, 'Cancelled')}
                                            className="px-3 py-1.5 text-xs font-medium bg-red-100 text-red-700 rounded hover:bg-red-200"
                                        >
                                            Cancel
                                        </button>
                                    </>
                                )}
                            </div>

                            <div className="flex gap-3">
                                <button onClick={() => setSelectedInvoice(null)} className="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                    Close
                                </button>
                                <button
                                    onClick={() => handleDownload(selectedInvoice.id)}
                                    className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                >
                                    Download PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default InvoiceManager;
