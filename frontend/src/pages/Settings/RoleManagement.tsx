import React, { useState, useEffect } from 'react';
import { Shield, Plus, Edit2, Trash2, X } from 'lucide-react';

const API_URL = import.meta.env.VITE_API_URL;

const RoleManagement: React.FC = () => {
    const [roles, setRoles] = useState<any[]>([]);
    const [companyTypes, setCompanyTypes] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);
    const [showModal, setShowModal] = useState(false);
    const [editingRole, setEditingRole] = useState<any>(null);
    const [formData, setFormData] = useState({ name: '', description: '', company_type_id: '', is_super_admin: false });

    useEffect(() => {
        fetchRoles();
        fetchCompanyTypes();
    }, []);

    const fetchRoles = async () => {
        const response = await fetch(`${API_URL}/settings/roles`, {
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
        });
        const data = await response.json();
        setRoles(data);
        setLoading(false);
    };

    const fetchCompanyTypes = async () => {
        const response = await fetch(`${API_URL}/settings/company-types`, {
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
        });
        const data = await response.json();
        setCompanyTypes(data);
    };

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        const url = editingRole
            ? `${API_URL}/settings/roles/${editingRole.id}`
            : `${API_URL}/settings/roles`;
        const method = editingRole ? 'PUT' : 'POST';

        const payload = {
            ...formData,
            company_type_id: formData.company_type_id || null,
            is_super_admin: formData.is_super_admin ? 1 : 0
        };

        await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${localStorage.getItem('token')}`
            },
            body: JSON.stringify(payload)
        });

        setShowModal(false);
        setEditingRole(null);
        setFormData({ name: '', description: '', company_type_id: '', is_super_admin: false });
        fetchRoles();
    };

    const handleDelete = async (id: number) => {
        if (!confirm('Are you sure you want to delete this role?')) return;

        const response = await fetch(`${API_URL}/settings/roles/${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
        });

        if (response.ok) {
            fetchRoles();
        } else {
            const error = await response.json();
            alert(error.message || 'Failed to delete role');
        }
    };

    const handleEdit = (role: any) => {
        setEditingRole(role);
        setFormData({
            name: role.name,
            description: role.description || '',
            company_type_id: role.company_type_id || '',
            is_super_admin: role.is_super_admin === 1
        });
        setShowModal(true);
    };

    if (loading) return <div className="p-6">Loading...</div>;

    return (
        <div className="p-6">
            <div className="flex justify-between items-center mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-gray-800">Role Management</h1>
                    <p className="text-gray-600">Manage roles and permissions</p>
                </div>
                <button
                    onClick={() => { setShowModal(true); setEditingRole(null); setFormData({ name: '', description: '', company_type_id: '', is_super_admin: false }); }}
                    className="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    <Plus size={20} /> Add Role
                </button>
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-gray-100">
                <table className="w-full">
                    <thead className="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company Type</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Users</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rights</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Super Admin</th>
                            <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-gray-200">
                        {roles.map((role) => (
                            <tr key={role.id} className="hover:bg-gray-50">
                                <td className="px-6 py-4 text-sm font-medium text-gray-900">{role.name}</td>
                                <td className="px-6 py-4 text-sm text-gray-600">{role.company_type_name || 'Global'}</td>
                                <td className="px-6 py-4 text-sm text-gray-600">{role.user_count}</td>
                                <td className="px-6 py-4 text-sm text-gray-600">{role.rights_count}</td>
                                <td className="px-6 py-4">
                                    {role.is_super_admin === 1 && (
                                        <span className="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                                            Super Admin
                                        </span>
                                    )}
                                </td>
                                <td className="px-6 py-4 text-right">
                                    <button onClick={() => handleEdit(role)} className="text-blue-600 hover:text-blue-800 mr-3">
                                        <Edit2 size={18} />
                                    </button>
                                    <button onClick={() => handleDelete(role.id)} className="text-red-600 hover:text-red-800">
                                        <Trash2 size={18} />
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-md">
                        <div className="flex justify-between items-center mb-4">
                            <h2 className="text-xl font-bold">{editingRole ? 'Edit Role' : 'Add Role'}</h2>
                            <button onClick={() => setShowModal(false)}><X size={24} /></button>
                        </div>
                        <form onSubmit={handleSubmit}>
                            <div className="mb-4">
                                <label className="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <input
                                    type="text"
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    className="w-full border border-gray-300 rounded-lg px-3 py-2"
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
                                />
                            </div>
                            <div className="mb-4">
                                <label className="block text-sm font-medium text-gray-700 mb-2">Company Type</label>
                                <select
                                    value={formData.company_type_id}
                                    onChange={(e) => setFormData({ ...formData, company_type_id: e.target.value })}
                                    className="w-full border border-gray-300 rounded-lg px-3 py-2"
                                >
                                    <option value="">Global (All Companies)</option>
                                    {companyTypes.map((ct) => (
                                        <option key={ct.id} value={ct.id}>{ct.name}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="mb-4">
                                <label className="flex items-center gap-2">
                                    <input
                                        type="checkbox"
                                        checked={formData.is_super_admin}
                                        onChange={(e) => setFormData({ ...formData, is_super_admin: e.target.checked })}
                                        className="rounded"
                                    />
                                    <span className="text-sm font-medium text-gray-700">Super Admin (All Permissions)</span>
                                </label>
                            </div>
                            <div className="flex gap-2">
                                <button type="submit" className="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                    {editingRole ? 'Update' : 'Create'}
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

export default RoleManagement;
