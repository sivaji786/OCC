import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Target, AlertTriangle, CheckCircle, Calculator } from 'lucide-react';
import {
    getScoringModels,
    getScoringCriteria,
    evaluateOpportunity,
    getOpportunityScores
} from '../../../services/api';
import { Button } from '../../../components/common/index.tsx';

interface ScoringTabProps {
    opportunityId: string;
}

const ScoringTab: React.FC<ScoringTabProps> = ({ opportunityId }) => {
    const queryClient = useQueryClient();
    const [isEvaluating, setIsEvaluating] = useState(false);
    const [selectedModel, setSelectedModel] = useState<string>('');
    const [scores, setScores] = useState<Record<string, number>>({});

    // Fetch existing scores
    const { data: pastScores = [] } = useQuery({
        queryKey: ['opportunity-scores', opportunityId],
        queryFn: () => getOpportunityScores(Number(opportunityId)),
        enabled: !!opportunityId
    });

    // Fetch available scoring models
    const { data: scoringModels = [] } = useQuery({
        queryKey: ['scoring-models'],
        queryFn: getScoringModels,
    });

    // Fetch criteria when a model is selected
    const { data: criteria = [] } = useQuery({
        queryKey: ['scoring-criteria', selectedModel],
        queryFn: () => getScoringCriteria(Number(selectedModel)),
        enabled: !!selectedModel,
    });

    const evaluateMutation = useMutation({
        mutationFn: (data: any) => evaluateOpportunity(Number(opportunityId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['opportunity-scores', opportunityId] });
            setIsEvaluating(false);
            setSelectedModel('');
            setScores({});
        }
    });

    const handleScoreChange = (criteriaId: number, value: number) => {
        setScores(prev => ({ ...prev, [criteriaId]: value }));
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        const criteriaScores = Object.entries(scores).map(([cid, val]) => ({
            criteria_id: Number(cid),
            score_value: val
        }));

        evaluateMutation.mutate({
            scoring_model_id: Number(selectedModel),
            criteria_scores: criteriaScores
        });
    };

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-bold text-slate-900">Opportunity Scoring</h3>
                {!isEvaluating && (
                    <button
                        onClick={() => setIsEvaluating(true)}
                        className="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold hover:bg-primary-700 transition-colors"
                    >
                        New Evaluation
                    </button>
                )}
            </div>

            {isEvaluating ? (
                <div className="bg-white border border-slate-200 rounded-xl p-6">
                    <h4 className="font-bold text-slate-900 mb-4">New Evaluation</h4>
                    <form onSubmit={handleSubmit} className="space-y-6">
                        <div>
                            <label className="block text-sm font-medium text-slate-700 mb-2">
                                Select Scoring Model
                            </label>
                            <select
                                value={selectedModel}
                                onChange={(e) => setSelectedModel(e.target.value)}
                                className="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                required
                            >
                                <option value="">-- Select Model --</option>
                                {scoringModels.map((m: any) => (
                                    <option key={m.id} value={m.id}>{m.name}</option>
                                ))}
                            </select>
                        </div>

                        {selectedModel && (
                            <div className="space-y-4">
                                <h5 className="font-bold text-sm text-slate-700 border-b pb-2">Scoring Criteria</h5>
                                {criteria.length === 0 ? (
                                    <p className="text-sm text-slate-500 italic">No criteria defined for this model.</p>
                                ) : (
                                    criteria.map((c: any) => (
                                        <div key={c.id} className="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                                            <div>
                                                <label className="block text-sm font-medium text-slate-700">{c.name}</label>
                                                <span className="text-xs text-slate-500">Weight: {c.weight} | Max: {c.max_score}</span>
                                            </div>
                                            <input
                                                type="number"
                                                min="0"
                                                max={c.max_score}
                                                value={scores[c.id] || ''}
                                                onChange={(e) => handleScoreChange(c.id, Number(e.target.value))}
                                                className="w-full border border-slate-300 rounded-lg px-4 py-2"
                                                placeholder={`0 - ${c.max_score}`}
                                                required
                                            />
                                        </div>
                                    ))
                                )}
                            </div>
                        )}

                        <div className="flex justify-end gap-3 pt-4 border-t">
                            <Button type="button" variant="outline" onClick={() => setIsEvaluating(false)}>
                                Cancel
                            </Button>
                            <Button
                                type="submit"
                                disabled={evaluateMutation.isPending || !selectedModel}
                            >
                                {evaluateMutation.isPending ? 'Submitting...' : 'Submit Evaluation'}
                            </Button>
                        </div>
                    </form>
                </div>
            ) : (
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div className="lg:col-span-2 space-y-4">
                        {!Array.isArray(pastScores) || pastScores.length === 0 ? (
                            <div className="bg-slate-50 rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                                <Target size={48} className="mx-auto text-slate-300 mb-4" />
                                <p>No evaluations performed yet.</p>
                            </div>
                        ) : (
                            pastScores.map((score: any) => (
                                <div key={score.id} className="bg-white border border-slate-200 rounded-xl p-4 flex justify-between items-center">
                                    <div>
                                        <h4 className="font-bold text-slate-900">Score: {score.total_score}</h4>
                                        <p className="text-sm text-slate-500">Classification: <span className="font-medium text-slate-700">{score.classification}</span></p>
                                    </div>
                                    <div className="flex items-center text-green-600 bg-green-50 px-3 py-1 rounded-full text-xs font-bold">
                                        <CheckCircle size={14} className="mr-1" /> Completed
                                    </div>
                                </div>
                            ))
                        )}
                    </div>

                    <div className="space-y-4">
                        <div className="bg-amber-50 border border-amber-200 rounded-xl p-4">
                            <div className="flex items-start">
                                <AlertTriangle className="text-amber-500 mt-0.5 mr-3 flex-shrink-0" size={20} />
                                <div>
                                    <h4 className="font-bold text-amber-800 text-sm">Evaluation Required</h4>
                                    <p className="text-amber-700 text-sm mt-1">
                                        This opportunity needs to be scored before it can proceed to the 'Approved' stage.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-slate-50 border border-slate-200 rounded-xl p-4">
                            <div className="flex items-start">
                                <Calculator className="text-slate-400 mt-0.5 mr-3 flex-shrink-0" size={20} />
                                <div>
                                    <h4 className="font-bold text-slate-700 text-sm">How it works</h4>
                                    <p className="text-slate-500 text-xs mt-1">
                                        Select a scoring model and rate the opportunity against predefined criteria. The system calculates a weighted score to determine classification.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default ScoringTab;
