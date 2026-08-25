import React from 'react'
import { Link } from '@inertiajs/react'
import MlbBatterCard from '@/Components/MlbBatterCard'
import MlbPitcherCard from '@/Components/MlbPitcherCard'
import { useMlbRoster } from './hooks'

type Props = {
    team: string
}

const TEAM_LABEL: Record<string, string> = {
    dodgers: 'ドジャース',
    padres: 'パドレス',
}

export const MlbRoster = React.memo<Props>(function MlbRoster({ team }) {
    const { players, isLoading, error } = useMlbRoster(team)

    return (
        <div className="min-h-screen bg-slate-100 p-4">
            <div className="mx-auto flex max-w-5xl flex-col gap-4">
                <div className="flex items-center justify-between">
                    <h1 className="text-xl font-bold text-slate-800">{TEAM_LABEL[team] ?? team} 選手一覧</h1>
                    <Link href={route('web.top')} className="text-sm text-slate-500 underline">
                        TOPへ戻る
                    </Link>
                </div>

                {isLoading && <p className="text-center text-slate-500">読み込み中...</p>}
                {error && <p className="text-center text-amber-600">{error}</p>}

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {players.map((player) => (
                        player.cardType === 'pitcher'
                            ? <MlbPitcherCard key={player.id} player={player} />
                            : <MlbBatterCard key={player.id} player={player} />
                    ))}
                </div>
            </div>
        </div>
    )
})
export default MlbRoster
