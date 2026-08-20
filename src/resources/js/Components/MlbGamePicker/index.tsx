import React from 'react'
import type { ScheduleGameSummary } from '@/types/mlb'

type Props = {
    games: ScheduleGameSummary[]
    selectedGamePk: number | null
    onSelect: (gamePk: number) => void
}

export const MlbGamePicker = React.memo<Props>(function MlbGamePicker({ games, selectedGamePk, onSelect }) {
    if (games.length < 2) {
        return null
    }

    return (
        <div className="flex gap-2">
            {games.map((game) => (
                <button
                    key={game.gamePk}
                    type="button"
                    onClick={() => onSelect(game.gamePk)}
                    className={`rounded-full px-4 py-1 text-sm font-semibold ${game.gamePk === selectedGamePk ? 'bg-slate-800 text-white' : 'bg-slate-200 text-slate-700'
                        }`}
                >
                    {game.awayTeamName} @ {game.homeTeamName}
                </button>
            ))}
        </div>
    )
})
export default MlbGamePicker
