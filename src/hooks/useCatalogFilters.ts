'use client';

import { useState, useMemo, useCallback, useRef } from 'react';
import {
  ExamCatalogItem,
  ExamCategoryFilter,
  ExamFilters,
  PetSpeciesFilter,
  TurnaroundFilter,
} from '@/types';

const INITIAL_FILTERS: ExamFilters = {
  category: 'Todos',
  turnaround: 'Todos',
  species: 'Todos',
};

export function useCatalogFilters(items: ExamCatalogItem[]) {
  const [filters, setFilters] = useState<ExamFilters>(INITIAL_FILTERS);
  const [isLoading, setIsLoading] = useState(false);
  const timerRef = useRef<ReturnType<typeof setTimeout> | null>(null);

  const triggerSkeletonTransition = useCallback(
    (updater: (prev: ExamFilters) => ExamFilters) => {
      if (timerRef.current) clearTimeout(timerRef.current);
      setIsLoading(true);
      setFilters(updater);
      timerRef.current = setTimeout(() => {
        setIsLoading(false);
      }, 280);
    },
    []
  );

  const updateCategory = useCallback(
    (category: ExamCategoryFilter) => {
      triggerSkeletonTransition((prev) => ({ ...prev, category }));
    },
    [triggerSkeletonTransition]
  );

  const updateTurnaround = useCallback(
    (turnaround: TurnaroundFilter) => {
      triggerSkeletonTransition((prev) => ({ ...prev, turnaround }));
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
      const matchCategory =
        filters.category === 'Todos' || item.category === filters.category;
      const matchTurnaround =
        filters.turnaround === 'Todos' || item.turnaround === filters.turnaround;
      const matchSpecies =
        filters.species === 'Todos' ||
        item.species === filters.species ||
        item.species === 'Cães & Gatos';

      return matchCategory && matchTurnaround && matchSpecies;
    });
  }, [items, filters]);

  const hasActiveFilters =
    filters.category !== 'Todos' ||
    filters.turnaround !== 'Todos' ||
    filters.species !== 'Todos';

  return {
    filters,
    isLoading,
    filteredItems,
    hasActiveFilters,
    updateCategory,
    updateTurnaround,
    updateSpecies,
    resetFilters,
  };
}
