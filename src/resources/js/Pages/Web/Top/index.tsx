import React from 'react'
import { Link } from '@inertiajs/react'
import WebLayout from '@/Layouts/WebLayout'
import TitleText from '@/Components/TitleText'

export const Top = React.memo(function Top() {
    return (
        <WebLayout>
            <div className="flex flex-col items-center gap-6 p-8">
                <TitleText>TOP</TitleText>
                <Link
                    href={route('web.mlb')}
                    className="inline-flex items-center justify-center rounded-full bg-slate-800 px-6 py-2
                               font-semibold text-white transition hover:opacity-90"
                >
                    MLB観戦カードを開く
                </Link>
            </div>
        </WebLayout>
    )
})
export default Top
