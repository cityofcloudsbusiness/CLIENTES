import React from 'react';
import { motion } from 'framer-motion';
import { X } from 'lucide-react';
import { FindTheRiskView } from './FindTheRiskView';

export function FindTheRiskModal({ challenge, onClose, onCompleted }) {
    if (!challenge) {
        return null;
    }

    return (
        <div className="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/75 backdrop-blur-sm p-0 sm:p-4">
            <motion.div
                initial={{ opacity: 0, y: 36 }}
                animate={{ opacity: 1, y: 0 }}
                exit={{ opacity: 0, y: 36 }}
                className="w-full max-w-2xl max-h-[94vh] overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-[#F4F4F6] shadow-2xl"
            >
                <div className="sticky top-0 z-10 flex items-center justify-between border-b border-zinc-200 bg-white px-5 py-3.5">
                    <div>
                        <span className="text-[11px] font-black uppercase tracking-wider text-[#F40009]">
                            Fase Interativa · Encontre o Risco
                        </span>
                        <h3 className="text-sm font-black text-zinc-900">{challenge.title}</h3>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 hover:bg-zinc-200 cursor-pointer"
                    >
                        <X className="h-5 w-5" />
                    </button>
                </div>

                <div className="p-4">
                    <FindTheRiskView
                        challenges={[challenge]}
                        onCompleted={(res) => {
                            onCompleted?.(res);
                        }}
                    />
                </div>
            </motion.div>
        </div>
    );
}
