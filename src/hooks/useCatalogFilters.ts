'use client';

import { useMemo, useState } from 'react';
import { CatalogFiltersState, CatalogItem, PetTarget, ServiceCategory } from '@/types';

const INITIAL_FILTERS: CatalogFiltersState = {
  search: '',
  category: 'Todos',
  petTarget: 'Todos',
};

export function useCatalogFilters(items: CatalogItem[]) {
  const [filters, setFilters] = useState<CatalogFiltersState>(INITIAL_FILTERS);

  const filteredItems = useMemo(() => {
    const query = filters.search.trim().toLowerCase();

    return items.filter((item) => {
      const matchesCategory =
        filters.category === 'Todos' || item.category === filters.category;

      const matchesPet =
        filters.petTarget === 'Todos' ||
        item.petTarget === filters.petTarget ||
        item.petTarget === 'Cães e Gatos';

      const matchesSearch =
        !query ||
        item.title.toLowerCase().includes(query) ||
        item.summary.toLowerCase().includes(query) ||
        item.category.toLowerCase().includes(query) ||
        item.includes.some((inc) => inc.toLowerCase().includes(query));

      return matchesCategory && matchesPet && matchesSearch;
    });
  }, [items, filters]);

  const hasActiveFilters =
    filters.search.trim().length > 0 ||
    filters.category !== 'Todos' ||
    filters.petTarget !== 'Todos';

  const updateSearch = (search: string) =>
    setFilters((prev) => ({ ...prev, search }));

  const updateCategory = (category: ServiceCategory) =>
    setFilters((prev) => ({ ...prev, category }));

  const updatePetTarget = (petTarget: PetTarget) =>
    setFilters((prev) => ({ ...prev, petTarget }));

  const resetFilters = () => setFilters(INITIAL_FILTERS);

  return {
    filters,
    filteredItems,
    hasActiveFilters,
    updateSearch,
    updateCategory,
    updatePetTarget,
    resetFilters,
  };
}
