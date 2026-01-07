import React from 'react';
import StatsCard from '../../components/common/StatsCard';
import { Calendar, PenTool, CheckCircle, Clock } from 'lucide-react';

const MaintenanceCalendar: React.FC = () => {
    // Mock data for maintenance tasks
    const tasks = [
        { id: 1, asset: 'HVAC Unit A', task: 'Quarterly Filter Check', dueDate: '2026-01-15', status: 'Pending', priority: 'High' },
        { id: 2, asset: 'Fleet Vehicle #42', task: 'Oil Change', dueDate: '2026-01-20', status: 'Scheduled', priority: 'Medium' },
        { id: 3, asset: 'Generator Beta', task: 'Annual Inspection', dueDate: '2026-02-01', status: 'Planned', priority: 'Critical' },
    ];

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Maintenance Calendar</h1>
                    <p className="text-slate-500">Scheduled maintenance and compliance checks</p>
                </div>
                <div className="flex space-x-2">
                    <button className="px-4 py-2 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 text-slate-600 flex items-center">
                        <Calendar size={18} className="mr-2" /> View Calendar
                    </button>
                    <button className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 flex items-center">
                        <PenTool size={18} className="mr-2" /> Schedule Task
                    </button>
                </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {/* Summary Cards */}
                <StatsCard
                    title="Overdue"
                    value="0"
                    icon={Clock}
                    iconColor="red"
                />
                <StatsCard
                    title="Upcoming (7 days)"
                    value="2"
                    icon={Calendar}
                    iconColor="blue"
                />
                <StatsCard
                    title="Completed (This Month)"
                    value="12"
                    icon={CheckCircle}
                    iconColor="green"
                />
            </div>

            <div className="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <div className="p-6 border-b border-slate-200">
                    <h3 className="font-bold text-slate-900">Upcoming Maintenance Tasks</h3>
                </div>
                <div className="divide-y divide-slate-100">
                    {tasks.map(task => (
                        <div key={task.id} className="p-6 flex items-center justify-between hover:bg-slate-50 transition">
                            <div className="flex items-start space-x-4">
                                <div className={`mt-1 p-2 rounded-lg ${task.priority === 'Critical' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600'}`}>
                                    <PenTool size={20} />
                                </div>
                                <div>
                                    <h4 className="font-semibold text-slate-900">{task.task}</h4>
                                    <p className="text-sm text-slate-600">{task.asset} • Due: {task.dueDate}</p>
                                </div>
                            </div>
                            <div className="flex items-center space-x-4">
                                <span className={`px-3 py-1 rounded-full text-xs font-medium ${task.priority === 'Critical' ? 'bg-red-100 text-red-700' :
                                    task.priority === 'High' ? 'bg-orange-100 text-orange-700' :
                                        'bg-slate-100 text-slate-700'
                                    }`}>
                                    {task.priority}
                                </span>
                                <button className="text-slate-400 hover:text-slate-600">Details</button>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
};

export default MaintenanceCalendar;
