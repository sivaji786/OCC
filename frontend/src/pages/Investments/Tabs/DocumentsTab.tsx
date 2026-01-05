import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { FileText, Upload, X } from 'lucide-react';
import { getInvestmentDocuments, addInvestmentDocument } from '../../../services/api';

interface DocumentsTabProps {
    investmentId: string;
}

interface Document {
    id: number;
    title: string;
    category: string;
    file_path: string;
    version_number: number;
    uploaded_at: string;
    uploaded_by: number;
}

const DocumentsTab: React.FC<DocumentsTabProps> = ({ investmentId }) => {
    const queryClient = useQueryClient();
    const [isAdding, setIsAdding] = useState(false);
    const [newDoc, setNewDoc] = useState({
        title: '',
        category: 'other',
        file_path: '', // In a real app, this would be handled by a file upload
    });

    const { data: documents, isLoading } = useQuery<Document[]>({
        queryKey: ['investmentDocuments', investmentId],
        queryFn: () => getInvestmentDocuments(Number(investmentId)),
    });

    const mutation = useMutation({
        mutationFn: (data: any) => addInvestmentDocument(Number(investmentId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['investmentDocuments', investmentId] });
            setIsAdding(false);
            setNewDoc({ title: '', category: 'other', file_path: '' });
        },
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        // Mock file upload - in reality we'd upload to server and get path
        const docData = {
            ...newDoc,
            file_path: newDoc.file_path || '/uploads/mock/document.pdf', // Fallback for demo
            uploaded_by: 1, // Mock user ID 
        };
        mutation.mutate(docData);
    };

    if (isLoading) return <div className="text-center py-8">Loading documents...</div>;

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-bold text-slate-900">Investment Documents</h3>
                <button
                    onClick={() => setIsAdding(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold hover:bg-primary-700 transition-colors"
                >
                    <Upload size={16} className="mr-2" />
                    Upload Document
                </button>
            </div>

            {isAdding && (
                <div className="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <div className="flex justify-between items-center mb-4">
                        <h4 className="font-bold text-slate-700">Upload New Document</h4>
                        <button onClick={() => setIsAdding(false)} className="text-slate-400 hover:text-slate-600">
                            <X size={20} />
                        </button>
                    </div>
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Title</label>
                                <input
                                    type="text"
                                    value={newDoc.title}
                                    onChange={e => setNewDoc({ ...newDoc, title: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                    required
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Category</label>
                                <select
                                    value={newDoc.category}
                                    onChange={e => setNewDoc({ ...newDoc, category: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="term_sheet">Term Sheet</option>
                                    <option value="IM">IM</option>
                                    <option value="legal_doc">Legal Doc</option>
                                    <option value="board_approval">Board Approval</option>
                                    <option value="contract">Contract</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-slate-700 mb-1">Mock File Path (Demo)</label>
                            <input
                                type="text"
                                value={newDoc.file_path}
                                onChange={e => setNewDoc({ ...newDoc, file_path: e.target.value })}
                                placeholder="/uploads/..."
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                            />
                        </div>
                        <div className="flex justify-end pt-2">
                            <button
                                type="button"
                                onClick={() => setIsAdding(false)}
                                className="mr-3 px-4 py-2 text-slate-600 hover:text-slate-800 font-medium"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                disabled={mutation.isPending}
                                className="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold hover:bg-primary-700 transition-colors disabled:opacity-50"
                            >
                                {mutation.isPending ? 'Uploading...' : 'Save Document'}
                            </button>
                        </div>
                    </form>
                </div>
            )}

            {documents && documents.length > 0 ? (
                <div className="bg-white border border-slate-200 rounded-xl overflow-hidden">
                    <table className="min-w-full divide-y divide-slate-200">
                        <thead className="bg-slate-50">
                            <tr>
                                <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Title</th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Version</th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Uploaded</th>
                                <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody className="bg-white divide-y divide-slate-200">
                            {documents.map((doc) => (
                                <tr key={doc.id}>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <div className="flex items-center">
                                            <FileText size={18} className="text-slate-400 mr-2" />
                                            <span className="text-sm font-medium text-slate-900">{doc.title}</span>
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <span className="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-800">
                                            {doc.category}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-500">v{doc.version_number}</td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                        {doc.uploaded_at ? new Date(doc.uploaded_at).toLocaleDateString() : '-'}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="#" className="text-primary-600 hover:text-primary-900">Download</a>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            ) : (
                <div className="bg-slate-50 rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                    <FileText size={48} className="mx-auto text-slate-300 mb-4" />
                    <p>No documents uploaded yet.</p>
                </div>
            )}
        </div>
    );
};

export default DocumentsTab;
