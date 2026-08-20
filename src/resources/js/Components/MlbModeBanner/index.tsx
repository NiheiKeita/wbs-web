import React from 'react'
import type { GameMode } from '@/types/mlb'

type Props = {
    mode: GameMode
    isStale?: boolean
    hasError?: boolean
}

const MODE_LABEL: Record<GameMode, string> = {
    preview: '試合前',
    live: 'LIVE',
    final: '試合終了',
}

const MODE_CLASS: Record<GameMode, string> = {
    preview: 'bg-slate-700 text-white',
    live: 'bg-red-600 text-white',
    final: 'bg-slate-500 text-white',
}

export const MlbModeBanner = React.memo<Props>(function MlbModeBanner({ mode, isStale = false, hasError = false }) {
    return (
        <div className="flex items-center gap-3">
            <span className={`rounded-full px-4 py-1 text-sm font-bold tracking-wider ${MODE_CLASS[mode]}`}>
                {MODE_LABEL[mode]}
            </span>
            {(isStale || hasError) && (
                <span className="text-xs text-amber-500">更新できていません</span>
            )}
        </div>
    )
})
export default MlbModeBanner
