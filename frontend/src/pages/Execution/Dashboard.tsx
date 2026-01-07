import React from 'react';
import { Card } from '../../components/common';
import { Layers, CheckSquare, Clock, FileText, AlertTriangle } from 'lucide-react';
import { useNavigate } from 'react-router-dom';

const ProjectExecutionDashboard: React.FC = () => {
    const navigate = useNavigate();

    const modules = [
        { name: 'WBS & Gantt', icon: Layers, path: 'wbs', color: 'bg-blue-500' },
        { name: 'Task Kanban', icon: CheckSquare, path: 'kanban', color: 'bg-green-500' },
        { name: 'Time Tracking', icon: Clock, path: 'timesheets', color: 'bg-purple-500' },
        { name: 'Documents', icon: FileText, path: 'documents', color: 'bg-orange-500' },
        { name: 'Change Requests', icon: AlertTriangle, path: 'change-requests', color: 'bg-red-500' },
    ];

    return (
        <div className="space-y-6">
            <h1 className="text-2xl font-bold text-slate-900">Project Execution</h1>
            <p className="text-slate-500">Manage work breakdown, tasks, and project deliverables.</p>

            <div className="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                {modules.map((m) => (
                    <Card
                        key={m.name}
                        className="p-6 hover:shadow-lg transition-shadow cursor-pointer flex flex-col items-center justify-center text-center gap-4 group"
                        onClick={() => navigate(m.path)} // Relative path navigation
                    >
                        <div className={`p-4 rounded-full ${m.color} text-white group-hover:scale-110 transition-transform`}>
                            <m.icon size={24} />
                        </div>
                        <h3 className="font-bold text-slate-800">{m.name}</h3>
                    </Card>
                ))}
            </div>

            {/* Placeholder for Dashboard Widgets */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <Card className="p-6 min-h-[300px]">
                    <h3 className="text-lg font-bold mb-4">Task Status Overview</h3>
                    <div className="flex items-center justify-center h-full text-slate-400">
                        Chart: Tasks by Status
                    </div>
                </Card>
                <Card className="p-6 min-h-[300px]">
                    <h3 className="text-lg font-bold mb-4">Upcoming Deadlines</h3>
                    <div className="flex items-center justify-center h-full text-slate-400">
                        List: Tasks due this week
                    </div>
                </Card>
            </div>
        </div>
    );
};

export default ProjectExecutionDashboard;
