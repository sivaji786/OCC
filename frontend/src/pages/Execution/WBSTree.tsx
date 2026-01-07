import React, { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { getProjects, getWBSTree } from '../../services/api';
import { Card, LoadingSpinner, Button } from '../../components/common';

const WBSTree: React.FC = () => {
    const [selectedProjectId, setSelectedProjectId] = useState<string>('');
    const { data: projects } = useQuery({ queryKey: ['projects'], queryFn: () => getProjects() });

    // Auto-select first project?

    const { data: wbsTree, isLoading } = useQuery({
        queryKey: ['wbsTree', selectedProjectId],
        queryFn: () => getWBSTree(selectedProjectId),
        enabled: !!selectedProjectId
    });

    const renderTree = (nodes: any[]) => {
        return (
            <ul className="pl-4 border-l border-gray-200 space-y-2">
                {nodes.map((node) => (
                    <li key={node.id} className="relative">
                        <div className="flex items-center gap-2 p-2 hover:bg-slate-50 rounded">
                            <span className="font-mono text-xs bg-slate-100 px-1 rounded text-slate-500">{node.wbs_code}</span>
                            <span className="font-semibold text-slate-800">{node.name}</span>
                        </div>
                        {node.children && node.children.length > 0 && renderTree(node.children)}
                    </li>
                ))}
            </ul>
        );
    };

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h1 className="text-2xl font-bold">WBS Management</h1>
                <select
                    className="border p-2 rounded"
                    value={selectedProjectId}
                    onChange={(e) => setSelectedProjectId(e.target.value)}
                >
                    <option value="">Select Project</option>
                    {projects?.data?.map((p: any) => (
                        <option key={p.id} value={p.id}>{p.name}</option>
                    ))}
                </select>
            </div>

            <Card className="p-6">
                {!selectedProjectId ? (
                    <div className="text-center text-gray-400 py-12">Please select a project to view its WBS</div>
                ) : isLoading ? (
                    <LoadingSpinner />
                ) : wbsTree && wbsTree.length > 0 ? (
                    renderTree(wbsTree)
                ) : (
                    <div className="text-center py-8">
                        <p className="text-gray-500 mb-4">No WBS defined yet.</p>
                        <Button onClick={() => alert('TODO: Add WBS')}>Create Root Node</Button>
                    </div>
                )}
            </Card>
        </div>
    );
};

export default WBSTree;
