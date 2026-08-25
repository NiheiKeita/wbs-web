import React from 'react'
import type { PlayerCard } from '@/types/mlb'

type Props = {
    nextBatters: PlayerCard[]
}

const LABELS = ['NEXT', 'NEXT2']

export const MlbNextBatters = React.memo<Props>(function MlbNextBatters({ nextBatters }) {
    return (
        <div className="flex flex-col gap-2">
            <p className="text-sm font-bold text-slate-300">次の打者</p>
            <div className="flex gap-2">
                {LABELS.map((label, index) => {
                    const player = nextBatters[index]
                    return (
                        <div key={label} className="flex flex-1 flex-col items-center rounded bg-white p-2 text-center">
                            <span className="text-xs text-slate-400">{label}</span>
                            <span className="text-sm font-semibold text-slate-900">{player ? player.fullName : '未定'}</span>
                        </div>
                    )
                })}
            </div>
        </div>
    )
})
export default MlbNextBatters
