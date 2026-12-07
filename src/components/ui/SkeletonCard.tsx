import React from 'react';

export function SkeletonCard() {
  return (
    <div className="rounded-2xl bg-white border border-[#1D3FD1]/12 overflow-hidden shadow-sm animate-pulse flex flex-col h-[500px]">
      <div className="h-48 bg-[#EBF0FF] w-full" />
      <div className="p-6 flex-1 flex flex-col justify-between">
        <div className="space-y-3">
          <div className="h-3 w-28 bg-[#EBF0FF] rounded-full" />
          <div className="h-6 w-4/5 bg-[#DCE5FF] rounded-lg" />
          <div className="h-4 w-full bg-[#F3F6FF] rounded" />
          <div className="flex gap-2 pt-2">
            <div className="h-6 w-20 bg-[#FFF8D6] rounded-full" />
            <div className="h-6 w-24 bg-[#EBF0FF] rounded-full" />
            <div className="h-6 w-16 bg-[#F3F6FF] rounded-full" />
          </div>
        </div>
        <div className="space-y-3 pt-4 border-t border-[#1D3FD1]/10">
          <div className="grid grid-cols-2 gap-2 pt-2">
            <div className="h-11 bg-[#EBF0FF] rounded-full" />
            <div className="h-11 bg-[#1D3FD1]/25 rounded-full" />
          </div>
        </div>
      </div>
    </div>
  );
}
