import React from 'react'
import MlbModeBanner from '@/Components/MlbModeBanner'
import MlbGamePicker from '@/Components/MlbGamePicker'
import MlbScoreboard from '@/Components/MlbScoreboard'
import MlbCurrentMatchup from '@/Components/MlbCurrentMatchup'
import MlbNextBatters from '@/Components/MlbNextBatters'
import { useMlb } from './hooks'

export const Mlb = React.memo(function Mlb() {
    const { games, selectedGamePk, liveGame, error, selectGame } = useMlb()

    return (
        <div className="flex min-h-screen flex-col items-center bg-slate-900 p-4">
            <div className="flex w-full max-w-xl flex-col gap-4">
                <MlbGamePicker games={games} selectedGamePk={selectedGamePk} onSelect={selectGame} />

                {liveGame ? (
                    <>
                        <MlbModeBanner mode={liveGame.mode} isStale={liveGame.stale} hasError={error !== null} />
                        <MlbScoreboard game={liveGame} />
                        <div className="rounded-lg bg-white p-4">
                            <MlbCurrentMatchup pitcher={liveGame.currentPitcher} batter={liveGame.currentBatter} />
                        </div>
                        <div className="rounded-lg bg-white p-4">
                            <MlbNextBatters nextBatters={liveGame.nextBatters} />
                        </div>
                    </>
                ) : (
                    <p className="text-center text-white">読み込み中...</p>
                )}
            </div>
        </div>
    )
})
export default Mlb
