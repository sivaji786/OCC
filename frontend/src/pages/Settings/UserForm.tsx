import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';

const API_URL = import.meta.env.VITE_API_URL;

const UserForm: React.FC = () => {
    const { userId } = useParams<{ userId: string }>();
    const navigate = useNavigate();
    const [roles, setRoles] = useState<any[]>([]);
    const [selectedRoles, setSelectedRoles] = useState<number[]>([]);
    const [currentCompanyType, setCurrentCompanyType] = useState<any>(null);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [formData, setFormData] = useState({
        email: '',
        password: '',
        status: 'active'
    });

    const isEditing = !!userId;

    useEffect(() => {
        const loadData = async () => {
            setLoading(true);
            await fetchCurrentCompanyType();
            if (userId) {
                await fetchUser();
            } else {
                setLoading(false);
            }
        };
        loadData();
    }, [userId]);

    const fetchCurrentCompanyType = async () => {
        try {
            const response = await fetch(`${API_URL}/settings/current-company-type`, {
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
            });
            const data = await response.json();
            console.log('Company type loaded:', data.company_type);
            setCurrentCompanyType(data.company_type);

            // Fetch roles for this company type, or all roles if no company type is set
            if (data.company_type?.id) {
                await fetchRoles(data.company_type.id);
            } else {
                // No company type set, fetch all roles
                await fetchAllRoles();
            }
        } catch (error) {
            console.error('Error fetching company type:', error);
            // On error, try to fetch all roles
            await fetchAllRoles();
        }
    };

    const fetchAllRoles = async () => {
        try {
            const response = await fetch(`${API_URL}/settings/roles`, {
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
            });
            const data = await response.json();
            console.log('All roles loaded:', data);
            setRoles(data);
        } catch (error) {
            console.error('Error fetching all roles:', error);
        }
    };

    const fetchRoles = async (companyTypeId: number) => {
        try {
            const response = await fetch(`${API_URL}/settings/roles/${companyTypeId}`, {
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
            });
            const data = await response.json();
            console.log('Roles loaded:', data);
            setRoles(data);
        } catch (error) {
            console.error('Error fetching roles:', error);
        }
    };

    const fetchUser = async () => {
        try {
            const [usersRes, rolesRes] = await Promise.all([
                fetch(`${API_URL}/settings/users`, {
                    headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
                }),
                fetch(`${API_URL}/settings/users/${userId}/roles`, {
                    headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
                })
            ]);

            const users = await usersRes.json();
            const user = users.find((u: any) => u.id === parseInt(userId!));
            const userRoles = await rolesRes.json();

            console.log('Loaded user:', user);
            console.log('Loaded user roles:', userRoles);

            if (user) {
                const newFormData = {
                    email: user.email,
                    password: '',
                    status: user.status
                };
                console.log('Setting form data:', newFormData);
                setFormData(newFormData);
                setSelectedRoles(userRoles.map((r: any) => r.id));
            }
        } catch (error) {
            console.error('Error fetching user:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleRoleToggle = (roleId: number) => {
        setSelectedRoles(prev =>
            prev.includes(roleId)
                ? prev.filter(id => id !== roleId)
                : [...prev, roleId]
        );
    };

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setSaving(true);

        try {
            const url = isEditing
                ? `${API_URL}/settings/users/${userId}`
                : `${API_URL}/settings/users`;
            const method = isEditing ? 'PUT' : 'POST';

            const payload: any = {
                ...formData,
                company_type_id: currentCompanyType?.id || null
            };

            // Don't send password if editing and it's empty
            if (isEditing && !payload.password) {
                delete payload.password;
            }

            const response = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            const newUserId = isEditing ? userId : result.id;

            // Now assign roles
            if (newUserId) {
                // Get current roles if editing
                let currentRoleIds: number[] = [];
                if (isEditing) {
                    const rolesRes = await fetch(`${API_URL}/settings/users/${newUserId}/roles`, {
                        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
                    });
                    const currentRoles = await rolesRes.json();
                    currentRoleIds = currentRoles.map((r: any) => r.id);
                }

                // Remove roles that are no longer selected
                for (const roleId of currentRoleIds) {
                    if (!selectedRoles.includes(roleId)) {
                        await fetch(`${API_URL}/settings/users/${newUserId}/roles/${roleId}`, {
                            method: 'DELETE',
                            headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
                        });
                    }
                }

                // Add new roles
                for (const roleId of selectedRoles) {
                    if (!currentRoleIds.includes(roleId)) {
                        await fetch(`${API_URL}/settings/users/${newUserId}/roles`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${localStorage.getItem('token')}`
                            },
                            body: JSON.stringify({ role_id: roleId })
                        });
                    }
                }
            }

            navigate('/settings/users');
        } catch (error) {
            console.error('Error saving user:', error);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <div className="p-6">Loading...</div>;

    return (
        <div className="p-6">
            <div className="mb-6">
                <button
                    onClick={() => navigate('/settings/users')}
                    className="flex items-center gap-2 text-gray-600 hover:text-gray-900 mb-4"
                >
                    <ArrowLeft size={20} />
                    <span>Back to Users</span>
                </button>
                <h1 className="text-2xl font-bold text-gray-800">
                    {isEditing ? 'Edit User' : 'Add User'}
                </h1>
                <p className="text-gray-600">
                    {isEditing ? 'Update user details and roles' : 'Create a new user account'}
                </p>
                {!currentCompanyType && (
                    <div className="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p className="text-sm text-yellow-800">
                            ⚠️ No company type selected. Please go to <strong>Settings → General</strong> to select a company type first.
                        </p>
                    </div>
                )}
                {currentCompanyType && (
                    <div className="mt-2 inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-lg text-sm">
                        Company Type: {currentCompanyType.name}
                    </div>
                )}
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-2xl">
                <form onSubmit={handleSubmit}>
                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Email <span className="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            value={formData.email}
                            onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                            className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        />
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Password {isEditing && <span className="text-gray-500">(leave blank to keep current)</span>}
                            {!isEditing && <span className="text-red-500">*</span>}
                        </label>
                        <input
                            type="password"
                            value={formData.password}
                            onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                            className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required={!isEditing}
                        />
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Status <span className="text-red-500">*</span>
                        </label>
                        <select
                            value={formData.status}
                            onChange={(e) => setFormData({ ...formData, status: e.target.value })}
                            className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>

                    <div className="mb-6">
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Roles
                        </label>
                        <div className="border border-gray-300 rounded-lg p-3 max-h-60 overflow-y-auto">
                            {roles.length === 0 ? (
                                <p className="text-gray-500 text-sm">No roles available for this company type</p>
                            ) : (
                                <div className="space-y-2">
                                    {roles.map((role) => (
                                        <label
                                            key={role.id}
                                            className="flex items-center gap-2 p-2 hover:bg-gray-50 rounded cursor-pointer"
                                        >
                                            <input
                                                type="checkbox"
                                                checked={selectedRoles.includes(role.id)}
                                                onChange={() => handleRoleToggle(role.id)}
                                                className="rounded"
                                            />
                                            <div className="flex-1">
                                                <span className="font-medium text-gray-900">{role.name}</span>
                                                {role.description && (
                                                    <p className="text-xs text-gray-600">{role.description}</p>
                                                )}
                                                {role.is_super_admin === 1 && (
                                                    <span className="ml-2 px-2 py-0.5 text-xs rounded-full bg-purple-100 text-purple-800">
                                                        Super Admin
                                                    </span>
                                                )}
                                            </div>
                                        </label>
                                    ))}
                                </div>
                            )}
                        </div>
                        <p className="text-xs text-gray-500 mt-1">
                            Select one or more roles for this user
                        </p>
                    </div>

                    <div className="flex gap-3">
                        <button
                            type="submit"
                            disabled={saving}
                            className="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {saving ? 'Saving...' : (isEditing ? 'Update User' : 'Create User')}
                        </button>
                        <button
                            type="button"
                            onClick={() => navigate('/settings/users')}
                            className="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
};

export default UserForm;
