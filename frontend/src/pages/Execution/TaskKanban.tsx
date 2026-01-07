import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { getTasks, updateTaskStatus } from '../../services/api';
import { Card, LoadingSpinner } from '../../components/common';
// Drag and drop would be nice, but simple select dropdown for status is easier for MVP

const TaskKanban: React.FC = () => {
    const { data: tasks, isLoading, refetch } = useQuery({
        queryKey: ['tasks'], // Should filter by user or project ideally
        queryFn: () => getTasks()
    });

    const columns = ['NotStarted', 'InProgress', 'Review', 'Completed'];

    const handleStatusChange = async (taskId: number, newStatus: string) => {
        await updateTaskStatus(taskId, newStatus);
        refetch();
    };

    if (isLoading) return <LoadingSpinner text="Loading tasks..." />;

    return (
        <div className="h-[calc(100vh-150px)] overflow-x-auto">
            <div className="flex gap-4 h-full min-w-[1000px]">
                {columns.map(status => (
                    <div key={status} className="flex-1 bg-slate-50 rounded-xl p-4 flex flex-col min-w-[250px]">
                        <h3 className="font-bold text-slate-700 mb-4 flex justify-between">
                            {status.replace(/([A-Z])/g, ' $1').trim()}
                            <span className="bg-slate-200 text-slate-600 px-2 rounded-full text-xs flex items-center">
                                {tasks?.filter((t: any) => t.status === status).length || 0}
                            </span>
                        </h3>

                        <div className="flex-1 space-y-3 overflow-y-auto">
                            {tasks?.filter((t: any) => t.status === status).map((task: any) => (
                                <Card key={task.id} className="p-3 shadow-sm border border-slate-200 hover:shadow-md cursor-pointer group">
                                    <div className="text-sm font-bold text-slate-800 mb-1">{task.name}</div>
                                    <div className="text-xs text-slate-500 mb-2">{task.task_code}</div>

                                    <div className="flex justify-between items-center text-xs mt-2 pt-2 border-t border-slate-100">
                                        <span className={`px-1.5 py-0.5 rounded ${task.priority === 'High' ? 'bg-red-100 text-red-700' :
                                            task.priority === 'Medium' ? 'bg-yellow-100 text-yellow-700' :
                                                'bg-green-100 text-green-700'
                                            }`}>{task.priority}</span>

                                        {/* Quick move actions */}
                                        <div className="opacity-0 group-hover:opacity-100 transition-opacity flex gap-1">
                                            {status !== 'Completed' && (
                                                <button
                                                    onClick={(e) => { e.stopPropagation(); handleStatusChange(task.id, columns[columns.indexOf(status) + 1]); }}
                                                    className="bg-primary-100 text-primary-700 px-2 py-1 rounded hover:bg-primary-200"
                                                >
                                                    &rarr;
                                                </button>
                                            )}
                                        </div>
                                    </div>
                                </Card>
                            ))}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
};

export default TaskKanban;
