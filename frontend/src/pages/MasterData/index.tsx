export { default } from './MasterDataPage.tsx';
export { default as MasterDataForm } from './MasterDataForm.tsx';
import { MapPin, Target } from 'lucide-react';
export const entities = [
    { id: 'locations', label: 'Locations', icon: MapPin, description: 'Manage project locations' },
    { id: 'scoring-models', label: 'Scoring Models', icon: Target, description: 'Manage opportunity scoring models' },
];
