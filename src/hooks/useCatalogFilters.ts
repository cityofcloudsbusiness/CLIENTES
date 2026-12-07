'use client';

import { useState, useMemo, useCallback } from 'react';
import {
  CatalogFilters,
  CatalogItem,
  CareModalityFilter,
  SpecialtyAreaFilter,
  PetSpeciesFilter,
} from '@/types';

const INITIAL_FILTERS: CatalogFilters = {
  modality: 'Todas',
  specialty: 'Todas',
  species: 'Todos',
};

export function useCatalogFilters(items: CatalogItem[]) {
  const [filters, setFilters] = useState<CatalogFilters>(INITIAL_FILTERS);
  const [isLoading, setIsLoading] = useState(false);

  const triggerSkeletonTransition = useCallback((updater: (prev: CatalogFilters) => CatalogFilters) => {
    setIsLoading(true);
    setFilters(updater);
    const timer = setTimeout(() => {
      setIsLoading(false);
    }, 260);
    return () => clearTimeout(timer);
  }, []);

  const updateModality = useCallback(
    (modality: CareModalityFilter) => {
      triggerSkeletonTransition((prev) => ({ ...prev, modality }));
    },
    [triggerSkeletonTransition]
  );

  const updateSpecialty = useCallback(
    (specialty: SpecialtyAreaFilter) => {
      triggerSkeletonTransition((prev) => ({ ...prev, specialty }));
    },
    [triggerSkeletonTransition]
  );

  const updateSpecies = useCallback(
    (species: PetSpeciesFilter) => {
      triggerSkeletonTransition((prev) => ({ ...prev, species }));
    },
    [triggerSkeletonTransition]
  );

  const resetFilters = useCallback(() => {
    triggerSkeletonTransition(() => INITIAL_FILTERS);
  }, [triggerSkeletonTransition]);

  const filteredItems = useMemo(() => {
    return items.filter((item) => {
      const matchModality =
        filters.modality === 'Todas' || item.modality === filters.modality;
      const matchSpecialty =
        filters.specialty === 'Todas' || item.specialty === filters.specialty;
      const matchSpecies =
        filters.species === 'Todos' ||
        item.species === filters.species ||
        item.species === 'Cães & Gatos';

      return matchModality && matchSpecialty && matchSpecies;
    });
  }, [items, filters]);

  const hasActiveFilters =
    filters.modality !== 'Todas' ||
    filters.specialty !== 'Todas' ||
    filters.species !== 'Todos';

  return {
    filters,
    isLoading,
    filteredItems,
    hasActiveFilters,
    updateModality,
    updateSpecialty,
    updateSpecies,
    resetFilters,
  };
}
