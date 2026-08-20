import React from 'react'
import type { PlayerCard } from '@/types/mlb'

type Props = {
    player: PlayerCard
}

const GRADE_ROWS: Array<[keyof NonNullable<PlayerCard['batterStats']>, string]> = [
    ['meet', 'ミート'],
    ['power', 'パワー'],
    ['speed', '走力'],
    ['eye', '選球眼'],
    ['vsLeft', '対左'],
    ['vsRight', '対右'],
]

export const MlbBatterCard = React.memo<Props>(function MlbBatterCard({ player }) {
    const stats = player.batterStats

    return (
        <div className="flex flex-col gap-3 rounded-lg bg-white p-4 shadow">
            <div>
                <p className="text-lg font-bold">{player.fullName}</p>
                <p className="text-sm text-slate-500">
                    #{player.jerseyNumber} {player.position} {player.batSide}打 {player.pitchHand}投
                </p>
            </div>
            {stats && (
                <div className="grid grid-cols-2 gap-x-4 gap-y-1">
                    {GRADE_ROWS.map(([key, label]) => (
                        <div key={key} className="flex items-center justify-between text-sm">
                            <span className="text-slate-500">{label}</span>
                            <span className="font-mono text-base font-bold">{stats[key]}</span>
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
})
export default MlbBatterCard
