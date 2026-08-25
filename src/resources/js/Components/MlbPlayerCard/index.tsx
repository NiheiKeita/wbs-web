import React, { useState } from 'react'
import type { PlayerCard as PlayerCardType } from '@/types/mlb'

type Props = {
    player: PlayerCardType
}

const CORE_STATS: Record<'batter' | 'pitcher', Array<{ key: string, label: string }>> = {
    pitcher: [
        { key: 'velocity', label: '球威' },
        { key: 'control', label: '制球' },
        { key: 'stamina', label: 'スタミナ' },
    ],
    batter: [
        { key: 'meet', label: 'ミート' },
        { key: 'power', label: 'パワー' },
        { key: 'speed', label: '走力' },
    ],
}

export const MlbPlayerCard = React.memo<Props>(function MlbPlayerCard({ player }) {
    const [isFlipped, setIsFlipped] = useState(false)

    const stats = player.cardType === 'pitcher' ? player.pitcherStats : player.batterStats
    const coreStats = CORE_STATS[player.cardType]

    const gradeFor = (key: string): string => {
        if (!stats) return '-'
        const value = (stats as unknown as Record<string, string | null>)[key]
        return value ?? '-'
    }

    return (
        <div className="flex flex-col items-center gap-2">
            <div
                className="relative aspect-[3/4] w-full max-w-xs cursor-pointer"
                style={{ perspective: '1200px' }}
                onClick={() => setIsFlipped((flipped) => !flipped)}
            >
                <div
                    className="relative h-full w-full transition-transform duration-500"
                    style={{
                        transformStyle: 'preserve-3d',
                        transform: isFlipped ? 'rotateY(180deg)' : 'rotateY(0deg)',
                    }}
                >
                    <div
                        className="absolute inset-0 flex flex-col overflow-hidden rounded-2xl bg-white shadow-xl"
                        style={{ backfaceVisibility: 'hidden' }}
                    >
                        <div className="flex items-start justify-between bg-slate-800 px-4 py-3 text-white">
                            <span className="text-xs font-bold uppercase tracking-widest">
                                {player.teamCityLabel} • GAME DAY
                            </span>
                            <span className="text-4xl font-black leading-none">{player.jerseyNumber ?? '-'}</span>
                        </div>

                        <div className="relative flex-1 overflow-hidden bg-gradient-to-b from-slate-100 to-slate-300">
                            {player.photoUrl ? (
                                <img src={player.photoUrl} alt={player.fullName} className="h-full w-full object-cover" />
                            ) : (
                                <div className="flex h-full w-full items-center justify-center text-sm font-bold uppercase tracking-widest text-slate-400">
                                    IMAGE URL
                                </div>
                            )}
                            <div className="absolute inset-x-[-10%] bottom-6 -rotate-3 bg-red-600 py-1 text-center text-xs font-bold uppercase tracking-wide text-white shadow">
                                {player.fullName}
                            </div>
                        </div>

                        <div className="px-4 pt-3">
                            <p className="truncate text-lg font-bold leading-tight text-slate-900">{player.fullName}</p>
                            <div className="mt-1 flex items-center gap-2">
                                <span className="rounded bg-blue-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">
                                    {player.flavor.archetypeLabel}
                                </span>
                                <span className="text-xs text-slate-500">{player.flavor.positionLabel}</span>
                            </div>
                        </div>

                        <div className="flex gap-2 px-4 py-3">
                            {coreStats.map(({ key, label }) => (
                                <span key={key} className="rounded-full bg-slate-800 px-3 py-1 text-xs font-bold text-white">
                                    {label} {gradeFor(key)}
                                </span>
                            ))}
                        </div>

                        {player.flavor.specialAbilityLabel && (
                            <div className="mt-auto bg-gradient-to-r from-yellow-400 to-yellow-300 py-2 text-center text-sm font-bold text-slate-900">
                                ★ {player.flavor.specialAbilityLabel}
                            </div>
                        )}
                    </div>

                    <div
                        className="absolute inset-0 flex flex-col gap-4 overflow-y-auto rounded-2xl bg-slate-900 p-5 text-white shadow-xl"
                        style={{ backfaceVisibility: 'hidden', transform: 'rotateY(180deg)' }}
                    >
                        <div>
                            <p className="text-xl font-bold">{player.fullName}</p>
                            <p className="text-sm text-slate-400">
                                #{player.jerseyNumber ?? '-'} ・ {player.flavor.throwsBatsLabel} ・ {player.flavor.archetypeLabel}
                            </p>
                        </div>

                        <div>
                            <p className="mb-2 text-xs font-bold text-slate-400">基本能力</p>
                            <div className="flex flex-wrap gap-2">
                                {coreStats.map(({ key, label }) => (
                                    <span key={key} className="rounded-full bg-blue-600 px-3 py-1 text-xs font-bold">
                                        {label} {gradeFor(key)}
                                    </span>
                                ))}
                            </div>
                        </div>

                        {player.flavor.specialAbilityLabel && (
                            <div>
                                <p className="mb-2 text-xs font-bold text-slate-400">金特</p>
                                <span className="inline-block rounded-full bg-gradient-to-r from-yellow-400 to-yellow-300 px-3 py-1 text-xs font-bold text-slate-900">
                                    ★ {player.flavor.specialAbilityLabel}
                                </span>
                            </div>
                        )}

                        {player.flavor.abilityTags.length > 0 && (
                            <div>
                                <p className="mb-2 text-xs font-bold text-slate-400">特殊能力</p>
                                <div className="flex flex-wrap gap-2">
                                    {player.flavor.abilityTags.map((tag) => (
                                        <span key={tag} className="rounded-full bg-blue-600 px-3 py-1 text-xs font-bold">
                                            {tag}
                                        </span>
                                    ))}
                                </div>
                            </div>
                        )}

                        <div className="mt-auto rounded border-l-4 border-red-500 bg-slate-800 p-3">
                            <p className="mb-1 text-xs font-bold text-slate-300">観戦ポイント</p>
                            <p className="text-sm text-slate-200">{player.flavor.scoutingPoint}</p>
                        </div>
                    </div>
                </div>
            </div>
            <p className="text-xs text-slate-400">タップで表裏を切り替え</p>
        </div>
    )
})
export default MlbPlayerCard
