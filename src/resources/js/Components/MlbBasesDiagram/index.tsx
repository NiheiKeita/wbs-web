import React from 'react'
import type { Runners } from '@/types/mlb'

type Props = {
    runners: Runners
}

export const MlbBasesDiagram = React.memo<Props>(function MlbBasesDiagram({ runners }) {
    const baseClass = (occupied: boolean) =>
        `absolute h-4 w-4 -translate-x-1/2 -translate-y-1/2 rotate-45 border-2 ${occupied ? 'border-yellow-400 bg-yellow-400' : 'border-slate-500 bg-transparent'
        }`

    return (
        <div className="relative h-16 w-16" role="img" aria-label="ランナー状況">
            <div className={baseClass(runners.second)} style={{ top: '8%', left: '50%' }} />
            <div className={baseClass(runners.third)} style={{ top: '50%', left: '8%' }} />
            <div className={baseClass(runners.first)} style={{ top: '50%', left: '92%' }} />
        </div>
    )
})
export default MlbBasesDiagram
