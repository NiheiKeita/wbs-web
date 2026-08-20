import { useState } from 'react'
import type { PlayerCard } from '@/types/mlb'

export const useMlbCurrentMatchup = () => {
    const [selectedPlayer, setSelectedPlayer] = useState<PlayerCard | null>(null)

    const openPlayer = (player: PlayerCard) => setSelectedPlayer(player)
    const closePlayer = () => setSelectedPlayer(null)

    return { selectedPlayer, openPlayer, closePlayer }
}
