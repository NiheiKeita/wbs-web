import React from 'react'
import ModalView from '@/Components/ModalView'
import MlbBatterCard from '@/Components/MlbBatterCard'
import MlbPitcherCard from '@/Components/MlbPitcherCard'
import { useMlbCurrentMatchup } from './hooks'
import type { PlayerCard } from '@/types/mlb'

type Props = {
    pitcher: PlayerCard | null
    batter: PlayerCard | null
}

const MiniPlayer = React.memo<{ label: string, player: PlayerCard, onTap: (p: PlayerCard) => void }>(
    function MiniPlayer({ label, player, onTap }) {
        return (
            <button
                type="button"
                onClick={() => onTap(player)}
                className="flex flex-1 flex-col items-center gap-1 rounded-lg bg-slate-100 p-4 text-center hover:bg-slate-200"
            >
                <span className="text-xs text-slate-500">{label}</span>
                <span className="text-lg font-bold">{player.fullName}</span>
                <span className="text-xs text-slate-500">#{player.jerseyNumber} {player.position}</span>
            </button>
        )
    }
)

export const MlbCurrentMatchup = React.memo<Props>(function MlbCurrentMatchup({ pitcher, batter }) {
    const { selectedPlayer, openPlayer, closePlayer } = useMlbCurrentMatchup()

    return (
        <div className="flex flex-col gap-3">
            <p className="text-sm font-bold text-slate-600">現在の対戦</p>
            <div className="flex gap-3">
                {pitcher && <MiniPlayer label="投手" player={pitcher} onTap={openPlayer} />}
                {batter && <MiniPlayer label="打者" player={batter} onTap={openPlayer} />}
            </div>
            <ModalView isOpen={selectedPlayer !== null} onClose={closePlayer} title={selectedPlayer?.fullName ?? ''}>
                {selectedPlayer?.cardType === 'pitcher' && <MlbPitcherCard player={selectedPlayer} />}
                {selectedPlayer?.cardType === 'batter' && <MlbBatterCard player={selectedPlayer} />}
            </ModalView>
        </div>
    )
})
export default MlbCurrentMatchup
