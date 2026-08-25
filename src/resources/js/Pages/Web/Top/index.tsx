import React from 'react'
import { Link } from '@inertiajs/react'
import TitleText from '@/Components/TitleText'

export const Top = React.memo(function Top() {
    return (
        <div className="flex min-h-screen flex-col items-center gap-6 bg-white p-8">
            <TitleText>TOP</TitleText>
            <div className="flex flex-col gap-3">
                <Link
                    href={route('web.mlb')}
                    className="inline-flex items-center justify-center rounded-full bg-slate-800 px-6 py-2
                               font-semibold text-white transition hover:opacity-90"
                >
                    MLB観戦カードを開く
                </Link>
                <Link
                    href={route('web.mlb.roster', { team: 'dodgers' })}
                    className="inline-flex items-center justify-center rounded-full border-2 border-slate-800 px-6 py-2
                               font-semibold text-slate-800 transition hover:bg-slate-100"
                >
                    ドジャース選手一覧
                </Link>
                <Link
                    href={route('web.mlb.roster', { team: 'padres' })}
                    className="inline-flex items-center justify-center rounded-full border-2 border-slate-800 px-6 py-2
                               font-semibold text-slate-800 transition hover:bg-slate-100"
                >
                    パドレス選手一覧
                </Link>
            </div>
        </div>
    )
})
export default Top
