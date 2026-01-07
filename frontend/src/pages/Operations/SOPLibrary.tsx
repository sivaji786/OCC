import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { getSOPs } from '../../services/api';
import { Card, LoadingSpinner, Button } from '../../components/common';
import { FileText } from 'lucide-react';

const SOPLibrary: React.FC = () => {
    const { data: sops, isLoading } = useQuery({ queryKey: ['sops'], queryFn: getSOPs });

    if (isLoading) return <LoadingSpinner text="Loading SOPs..." />;

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h1 className="text-2xl font-bold">Standard Operating Procedures</h1>
                <Button>Upload SOP</Button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {sops?.map((sop: any) => (
                    <Card key={sop.id} className="p-6 hover:shadow-md transition-shadow">
                        <div className="flex justify-between items-start mb-4">
                            <div className="p-2 bg-slate-100 rounded text-slate-600">
                                <FileText size={20} />
                            </div>
                            <span className="text-xs bg-slate-100 px-2 py-1 rounded text-slate-500 font-mono">v{sop.version}</span>
                        </div>
                        <h3 className="font-bold text-lg mb-1">{sop.title}</h3>
                        <p className="text-sm text-slate-500 mb-4">{sop.code} • {sop.category}</p>

                        <div className="flex items-center justify-between text-sm text-slate-600 border-t pt-4">
                            <span>{sop.frequency}</span>
                            <span className={`px-2 py-0.5 rounded text-xs ${sop.status === 'Approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
                                }`}>{sop.status}</span>
                        </div>
                    </Card>
                ))}
                {sops?.length === 0 && <div className="col-span-full text-center text-gray-400 py-12">No SOPs found.</div>}
            </div>
        </div>
    );
};

export default SOPLibrary;
