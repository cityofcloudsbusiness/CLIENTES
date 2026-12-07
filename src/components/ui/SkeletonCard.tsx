import React from 'react';

export function SkeletonCard() {
  return (
    <div className="rounded-2xl bg-white border border-[#233876]/10 overflow-hidden shadow-sm animate-pulse">
      <div className="h-44 bg-[#EAF1FB]" />
      <div className="p-6 space-y-4">
        <div className="flex items-center justify-between gap-2">
          <div className="h-5 w-24 rounded-full bg-[#EAF1FB]" />
          <div className="h-4 w-16 rounded bg-[#F4F7FC]" />
        </div>
        <div className="space-y-2">
          <div className="h-6 w-4/5 rounded bg-[#EAF1FB]" />
          <div className="h-4 w-full rounded bg-[#F4F7FC]" />
        </div>
        <div className="grid grid-cols-3 gap-2 pt-2">
          <div className="h-12 rounded-lg bg-[#F4F7FC]" />
          <div className="h-12 rounded-lg bg-[#F4F7FC]" />
          <div className="h-12 rounded-lg bg-[#F4F7FC]" />
        </div>
        <div className="h-10 w-full rounded-md bg-[#EAF1FB]" />
      </div>
    </div>
  );
}
