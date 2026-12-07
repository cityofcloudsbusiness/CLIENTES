'use client';

import { useState, useEffect } from 'react';

export function useRotatedText(phrases: string[], intervalMs = 4200) {
  const [currentIndex, setCurrentIndex] = useState(0);

  useEffect(() => {
    if (!phrases || phrases.length <= 1) return;

    const timer = setInterval(() => {
      setCurrentIndex((prev) => (prev + 1) % phrases.length);
    }, intervalMs);

    return () => clearInterval(timer);
  }, [phrases, intervalMs]);

  return {
    currentText: phrases[currentIndex] || '',
    currentIndex,
  };
}
