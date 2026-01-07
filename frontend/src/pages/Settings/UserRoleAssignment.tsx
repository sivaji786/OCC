import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { ArrowLeft, Shield, Plus, X } from 'lucide-react';

const API_URL = import.meta.env.VITE_API_URL;

const UserRoleAssignment: React.FC = () => {
    const { userId } = useParams<{ userId: string }>();
    const navigate = useNavigate();
    const [user, setUser] = useState<any>(null);
    const [userRoles, setUserRoles] = useState<any[]>([]);
    const [availableRoles, setAvailableRoles] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchData();
    }, [userId]);

    const fetchData = async () => {
        try {
            const token = localStorage.getItem('token');

            // Fetch user details
            const usersRes = await fetch(`${API_URL}/settings/users`, {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            const users = await usersRes.json();
            const currentUser = users.find((u: any) => u.id === parseInt(userId!));
            setUser(currentUser);

            // Fetch user's current roles
            const userRolesRes = await fetch(`${API_URL}/settings/users/${userId}/roles`, {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            const roles = await userRolesRes.json();
            setUserRoles(roles);

            // Fetch available roles filtered by user's company type
            if (currentUser?.company_type_id) {
                const availableRes = await fetch(`${API_URL}/settings/roles/${currentUser.company_type_id}`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const available = await availableRes.json();
                setAvailableRoles(available);
            } else {
                // If no company type, fetch all roles
                const allRolesRes = await fetch(`${API_URL}/settings/roles`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const allRoles = await allRolesRes.json();
                setAvailableRoles(allRoles);
            }
        } catch (error) {
            console.error('Error fetching data:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleAssignRole = async (roleId: number) => {
        try {
            await fetch(`${API_URL}/settings/users/${userId}/roles`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                },
                body: JSON.stringify({ role_id: roleId })
            });
            fetchData(); // Refresh
        } catch (error) {
            console.error('Error assigning role:', error);
        }
    };

    const handleRemoveRole = async (roleId: number) => {
        if (!confirm('Are you sure you want to remove this role?')) return;

        try {
            await fetch(`${API_URL}/settings/users/${userId}/roles/${roleId}`, {
                method: 'DELETE',
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
            });
            fetchData(); // Refresh
        } catch (error) {
            console.error('Error removing role:', error);
        }
    };

    if (loading) return <div className="p-6">Loading...</div>;

    const assignedRoleIds = userRoles.map(r => r.id);
    const unassignedRoles = availableRoles.filter(r => !assignedRoleIds.includes(r.id));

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
                <h1 className="text-2xl font-bold text-gray-800">Manage Roles</h1>
                <p className="text-gray-600">Assign roles to {user?.email}</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {/* Assigned Roles */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 className="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <Shield className="text-blue-600" size={20} />
                        Assigned Roles ({userRoles.length})
                    </h2>
                    {userRoles.length === 0 ? (
                        <p className="text-gray-500 text-sm">No roles assigned yet</p>
                    ) : (
                        <div className="space-y-2">
                            {userRoles.map((role) => (
                                <div
                                    key={role.id}
                                    className="flex items-center justify-between p-3 bg-blue-50 border border-blue-100 rounded-lg"
                                >
                                    <div>
                                        <p className="font-medium text-gray-900">{role.name}</p>
                                        {role.description && (
                                            <p className="text-sm text-gray-600">{role.description}</p>
                                        )}
                                        {role.is_super_admin === 1 && (
                                            <span className="inline-block mt-1 px-2 py-0.5 text-xs rounded-full bg-purple-100 text-purple-800">
                                                Super Admin
                                            </span>
                                        )}
                                    </div>
                                    <button
                                        onClick={() => handleRemoveRole(role.id)}
                                        className="text-red-600 hover:text-red-800 p-1"
                                    >
                                        <X size={18} />
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Available Roles */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 className="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <Plus className="text-green-600" size={20} />
                        Available Roles ({unassignedRoles.length})
                    </h2>
                    {unassignedRoles.length === 0 ? (
                        <p className="text-gray-500 text-sm">All available roles have been assigned</p>
                    ) : (
                        <div className="space-y-2">
                            {unassignedRoles.map((role) => (
                                <div
                                    key={role.id}
                                    className="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors"
                                >
                                    <div className="flex-1">
                                        <p className="font-medium text-gray-900">{role.name}</p>
                                        {role.description && (
                                            <p className="text-sm text-gray-600">{role.description}</p>
                                        )}
                                        {role.is_super_admin === 1 && (
                                            <span className="inline-block mt-1 px-2 py-0.5 text-xs rounded-full bg-purple-100 text-purple-800">
                                                Super Admin
                                            </span>
                                        )}
                                    </div>
                                    <button
                                        onClick={() => handleAssignRole(role.id)}
                                        className="ml-3 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700"
                                    >
                                        Assign
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
};

export default UserRoleAssignment;
