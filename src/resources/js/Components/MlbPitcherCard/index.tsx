import React from 'react'
import MlbPitchBreakDiagram from '@/Components/MlbPitchBreakDiagram'
import type { PlayerCard } from '@/types/mlb'

type Props = {
    player: PlayerCard
}

export const MlbPitcherCard = React.memo<Props>(function MlbPitcherCard({ player }) {
    const stats = player.pitcherStats

    return (
        <div className="flex flex-col gap-3 rounded-lg bg-white p-4 shadow">
            <div>
                <p className="text-lg font-bold">{player.fullName}</p>
                <p className="text-sm text-slate-500">
                    #{player.jerseyNumber} {player.position} {player.pitchHand}投
                </p>
            </div>
            {stats && (
                <>
                    <div className="grid grid-cols-3 gap-x-4 gap-y-1">
                        <div className="flex flex-col items-center text-sm">
                            <span className="text-slate-500">球速</span>
                            <span className="font-mono text-lg font-bold">{stats.velocity ?? '-'}</span>
                        </div>
                        <div className="flex flex-col items-center text-sm">
                            <span className="text-slate-500">コントロール</span>
                            <span className="font-mono text-lg font-bold">{stats.control}</span>
                        </div>
                        <div className="flex flex-col items-center text-sm">
                            <span className="text-slate-500">スタミナ</span>
                            <span className="font-mono text-lg font-bold">{stats.stamina}</span>
                        </div>
                    </div>
                    <MlbPitchBreakDiagram pitchTypes={stats.pitchTypes} />
                </>
            )}
        </div>
    )
})
export default MlbPitcherCard
