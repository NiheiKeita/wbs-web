import React from 'react'
import MlbBasesDiagram from '@/Components/MlbBasesDiagram'
import type { LiveGameResponse } from '@/types/mlb'

type Props = {
    game: LiveGameResponse
}

export const MlbScoreboard = React.memo<Props>(function MlbScoreboard({ game }) {
    return (
        <div className="flex flex-col gap-4 rounded-lg bg-slate-800 p-4 text-white">
            <div className="flex items-center justify-between text-lg font-bold">
                <span>{game.awayTeamName}</span>
                <span className="text-2xl">{game.awayScore} - {game.homeScore}</span>
                <span>{game.homeTeamName}</span>
            </div>

            {game.mode === 'live' && (
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <span className="text-sm">
                            {game.isTopInning ? '表' : '裏'} {game.inning}回
                        </span>
                        <span className="text-sm">{game.outs} OUT</span>
                        <span className="text-sm">B {game.balls} - S {game.strikes}</span>
                    </div>
                    <MlbBasesDiagram runners={game.runners} />
                </div>
            )}
        </div>
    )
})
export default MlbScoreboard
