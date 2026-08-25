import { useEffect, useState } from 'react'
import type { PlayerCard, RosterResponse } from '@/types/mlb'

export const useMlbRoster = (team: string) => {
    const [players, setPlayers] = useState<PlayerCard[]>([])
    const [isLoading, setIsLoading] = useState(true)
    const [error, setError] = useState<string | null>(null)

    useEffect(() => {
        const controller = new AbortController()

        fetch(`/api/mlb/roster/${team}`, { signal: controller.signal })
            .then((res) => res.json() as Promise<RosterResponse>)
            .then((data) => {
                setPlayers(data.players)
                setError(null)
            })
            .catch((err) => {
                if (err.name === 'AbortError') return
                setError('選手一覧を取得できませんでした')
            })
            .finally(() => setIsLoading(false))

        return () => controller.abort()
    }, [team])

    return { players, isLoading, error }
}
