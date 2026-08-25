import React from 'react'
import MlbPlayerCard from '@/Components/MlbPlayerCard'
import type { PlayerCard } from '@/types/mlb'

type Props = {
    pitcher: PlayerCard | null
    batter: PlayerCard | null
}

export const MlbCurrentMatchup = React.memo<Props>(function MlbCurrentMatchup({ pitcher, batter }) {
    return (
        <div className="flex flex-col gap-3">
            <p className="text-sm font-bold text-slate-300">現在の対戦</p>
            <div className="grid grid-cols-2 gap-3">
                {pitcher && <MlbPlayerCard player={pitcher} />}
                {batter && <MlbPlayerCard player={batter} />}
            </div>
        </div>
    )
})
export default MlbCurrentMatchup
