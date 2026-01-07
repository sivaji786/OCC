import React, { useState, useEffect } from 'react';
import { Key, Plus, Edit2, Trash2, X } from 'lucide-react';

const API_URL = import.meta.env.VITE_API_URL;

const RightsManagement: React.FC = () => {
    const [rights, setRights] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);
    const [showModal, setShowModal] = useState(false);
    const [editingRight, setEditingRight] = useState<any>(null);
    const [formData, setFormData] = useState({ name: '', description: '' });

    useEffect(() => {
        fetchRights();
    }, []);

    const fetchRights = async () => {
        const response = await fetch(`${API_URL}/settings/rights`, {
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
        });
        const data = await response.json();
        setRights(data);
        setLoading(false);
    };

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        const url = editingRight
            ? `${API_URL}/settings/rights/${editingRight.id}`
            : `${API_URL}/settings/rights`;
        const method = editingRight ? 'PUT' : 'POST';

        await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${localStorage.getItem('token')}`
            },
            body: JSON.stringify(formData)
        });

        setShowModal(false);
        setEditingRight(null);
        setFormData({ name: '', description: '' });
        fetchRights();
    };

    const handleDelete = async (id: number) => {
        if (!confirm('Are you sure you want to delete this right?')) return;

        const response = await fetch(`${API_URL}/settings/rights/${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
        });

        if (response.ok) {
            fetchRights();
        } else {
            const error = await response.json();
            alert(error.message || 'Failed to delete right');
        }
    };

    const handleEdit = (right: any) => {
        setEditingRight(right);
        setFormData({ name: right.name, description: right.description || '' });
        setShowModal(true);
    };

    // Group rights by module
    const groupedRights = rights.reduce((acc, right) => {
        const module = right.name.split('.')[0];
        if (!acc[module]) acc[module] = [];
        acc[module].push(right);
        return acc;
    }, {} as Record<string, any[]>);

    if (loading) return <div className="p-6">Loading...</div>;

    return (
        <div className="p-6">
            <div className="flex justify-between items-center mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-gray-800">Rights Management</h1>
                    <p className="text-gray-600">Manage system permissions</p>
                </div>
                <button
                    onClick={() => { setShowModal(true); setEditingRight(null); setFormData({ name: '', description: '' }); }}
                    className="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    <Plus size={20} /> Add Right
                </button>
            </div>

            <div className="space-y-4">
                {Object.entries(groupedRights).map(([module, moduleRights]) => (
                    <div key={module} className="bg-white rounded-xl shadow-sm border border-gray-100">
                        <div className="px-6 py-3 bg-gray-50 border-b border-gray-200">
                            <h3 className="font-semibold text-gray-900 capitalize">{module}</h3>
                        </div>
                        <table className="w-full">
                            <thead className="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Permission</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Roles</th>
                                    <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200">
                                {moduleRights.map((right) => (
                                    <tr key={right.id} className="hover:bg-gray-50">
                                        <td className="px-6 py-4 text-sm font-mono text-gray-900">{right.name}</td>
                                        <td className="px-6 py-4 text-sm text-gray-600">{right.description || '-'}</td>
                                        <td className="px-6 py-4 text-sm text-gray-600">{right.role_count}</td>
                                        <td className="px-6 py-4 text-right">
                                            <button onClick={() => handleEdit(right)} className="text-blue-600 hover:text-blue-800 mr-3">
                                                <Edit2 size={18} />
                                            </button>
                                            <button onClick={() => handleDelete(right.id)} className="text-red-600 hover:text-red-800">
                                                <Trash2 size={18} />
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                ))}
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-md">
                        <div className="flex justify-between items-center mb-4">
                            <h2 className="text-xl font-bold">{editingRight ? 'Edit Right' : 'Add Right'}</h2>
                            <button onClick={() => setShowModal(false)}><X size={24} /></button>
                        </div>
                        <form onSubmit={handleSubmit}>
                            <div className="mb-4">
                                <label className="block text-sm font-medium text-gray-700 mb-2">
                                    Permission Name (format: module.action)
                                </label>
                                <input
                                    type="text"
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    className="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono"
                                    placeholder="e.g., projects.create"
                                    required
                                />
                            </div>
                            <div className="mb-4">
                                <label className="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea
                                    value={formData.description}
                                    onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                                    className="w-full border border-gray-300 rounded-lg px-3 py-2"
                                    rows={3}
                                    placeholder="Describe what this permission allows"
                                />
                            </div>
                            <div className="flex gap-2">
                                <button type="submit" className="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                    {editingRight ? 'Update' : 'Create'}
                                </button>
                                <button type="button" onClick={() => setShowModal(false)} className="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
};

export default RightsManagement;
