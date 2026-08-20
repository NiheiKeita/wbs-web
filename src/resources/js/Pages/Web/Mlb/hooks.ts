import { useCallback, useEffect, useRef, useState } from 'react'
import type { LiveGameResponse, ScheduleGameSummary, TodayGamesResponse } from '@/types/mlb'

const MAX_BACKOFF_MS = 60000

export const useMlb = () => {
    const [games, setGames] = useState<ScheduleGameSummary[]>([])
    const [selectedGamePk, setSelectedGamePk] = useState<number | null>(null)
    const [liveGame, setLiveGame] = useState<LiveGameResponse | null>(null)
    const [error, setError] = useState<string | null>(null)

    const timeoutRef = useRef<ReturnType<typeof setTimeout> | null>(null)
    const abortRef = useRef<AbortController | null>(null)
    const consecutiveFailuresRef = useRef(0)

    useEffect(() => {
        const controller = new AbortController()

        fetch('/api/mlb/games/today', { signal: controller.signal })
            .then((res) => res.json() as Promise<TodayGamesResponse>)
            .then((data) => {
                setGames(data.games)
                const recommended = data.games.find((g) => g.recommended) ?? data.games[0]
                if (recommended) {
                    setSelectedGamePk(recommended.gamePk)
                }
            })
            .catch((err) => {
                if (err.name === 'AbortError') return
                setError('本日の対象試合を取得できませんでした')
            })

        return () => controller.abort()
    }, [])

    const selectGame = useCallback((gamePk: number) => {
        setSelectedGamePk(gamePk)
    }, [])

    useEffect(() => {
        if (selectedGamePk === null) return

        const clearScheduled = () => {
            if (timeoutRef.current !== null) {
                clearTimeout(timeoutRef.current)
                timeoutRef.current = null
            }
        }

        const poll = () => {
            abortRef.current?.abort()
            const controller = new AbortController()
            abortRef.current = controller

            fetch(`/api/mlb/games/${selectedGamePk}/live`, { signal: controller.signal })
                .then((res) => res.json() as Promise<LiveGameResponse>)
                .then((data) => {
                    consecutiveFailuresRef.current = 0
                    setLiveGame(data)
                    setError(null)

                    if (data.mode === 'final' || data.pollIntervalHintMs === null) {
                        return
                    }

                    timeoutRef.current = setTimeout(poll, data.pollIntervalHintMs)
                })
                .catch((err) => {
                    if (err.name === 'AbortError') return
                    consecutiveFailuresRef.current += 1
                    setError('更新できていません')

                    const backoff = Math.min(
                        MAX_BACKOFF_MS,
                        7000 * 2 ** consecutiveFailuresRef.current,
                    )
                    timeoutRef.current = setTimeout(poll, backoff)
                })
        }

        clearScheduled()
        poll()

        return () => {
            clearScheduled()
            abortRef.current?.abort()
        }
    }, [selectedGamePk])

    return { games, selectedGamePk, liveGame, error, selectGame }
}
