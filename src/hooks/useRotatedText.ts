'use client';

import { useEffect, useState } from 'react';

export function useRotatedText(phrases: string[], intervalMs = 4500) {
  const [currentIndex, setCurrentIndex] = useState(0);

  useEffect(() => {
    if (phrases.length <= 1) return;
    const timer = window.setInterval(() => {
      setCurrentIndex((prev) => (prev + 1) % phrases.length);
    }, intervalMs);

    return () => window.clearInterval(timer);
  }, [phrases, intervalMs]);

  return {
    currentText: phrases[currentIndex] || '',
    currentIndex,
  };
}
