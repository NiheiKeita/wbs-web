import React from 'react'
import type { PitchTypeUsage } from '@/types/mlb'

type Props = {
    pitchTypes: PitchTypeUsage[]
}

export const MlbPitchBreakDiagram = React.memo<Props>(function MlbPitchBreakDiagram({ pitchTypes }) {
    if (pitchTypes.length === 0) {
        return <p className="text-sm text-slate-400">球種データがまだありません</p>
    }

    return (
        <ul className="flex flex-col gap-1">
            {pitchTypes.map((pitch) => (
                <li key={pitch.code} className="flex items-center justify-between text-sm">
                    <span className="font-semibold">{pitch.name}</span>
                    <span className="font-mono text-lg tracking-widest">{pitch.breakGlyph}</span>
                    <span className="text-slate-400">{pitch.count}球</span>
                </li>
            ))}
        </ul>
    )
})
export default MlbPitchBreakDiagram
