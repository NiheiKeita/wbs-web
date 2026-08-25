import { http, HttpResponse } from 'msw'
import type { LiveGameResponse, RosterResponse, TodayGamesResponse } from '@/types/mlb'

const headshotUrl = (id: number) =>
    `https://img.mlbstatic.com/mlb-photos/image/upload/d_people:generic:headshot:silo:current.png/r_max/w_320,q_auto:best/v1/people/${id}/headshot/silo/current`

const battingCard = {
    id: 660271,
    fullName: '大谷翔平',
    jerseyNumber: '17',
    position: 'DH',
    batSide: 'L',
    pitchHand: 'R',
    cardType: 'batter' as const,
    batterStats: { meet: 'S', power: 'S', speed: 'A', eye: 'A', vsLeft: 'S', vsRight: 'S' },
    pitcherStats: null,
    photoUrl: headshotUrl(660271),
    teamCityLabel: 'LOS ANGELES',
    flavor: {
        positionLabel: '指名打者',
        throwsBatsLabel: '右投左打',
        archetypeLabel: 'POWER HITTER',
        specialAbilityLabel: '怪童',
        abilityTags: ['広角打法', '長打力', '選球眼'],
        scoutingPoint: '長打力が魅力の強打者。長打の確率に注目。',
    },
}

const pitchingCard = {
    id: 660271,
    fullName: '大谷翔平',
    jerseyNumber: '17',
    position: 'P',
    batSide: 'L',
    pitchHand: 'R',
    cardType: 'pitcher' as const,
    batterStats: null,
    pitcherStats: {
        velocity: 'S',
        control: 'A',
        stamina: 'B',
        pitchTypes: [
            { code: 'ST', name: 'ST', breakGlyph: '→→→', count: 20 },
            { code: 'SP', name: 'SP', breakGlyph: '↓↓↓', count: 12 },
        ],
    },
    photoUrl: headshotUrl(660271),
    teamCityLabel: 'LOS ANGELES',
    flavor: {
        positionLabel: '投手',
        throwsBatsLabel: '右投左打',
        archetypeLabel: 'POWER ARM',
        specialAbilityLabel: '剛腕',
        abilityTags: ['奪三振', 'ノビ◎', '対ピンチ○'],
        scoutingPoint: '奪三振能力の高い投手。速球と空振りの多さに注目。',
    },
}

const nextBatter = {
    id: 605141,
    fullName: 'Mookie Betts',
    jerseyNumber: '50',
    position: 'SS',
    batSide: 'R',
    pitchHand: 'R',
    cardType: 'batter' as const,
    batterStats: { meet: 'A', power: 'A', speed: 'A', eye: 'A', vsLeft: 'A', vsRight: 'A' },
    pitcherStats: null,
    photoUrl: headshotUrl(605141),
    teamCityLabel: 'LOS ANGELES',
    flavor: {
        positionLabel: '遊撃手',
        throwsBatsLabel: '右投右打',
        archetypeLabel: 'CONTACT HITTER',
        specialAbilityLabel: null,
        abilityTags: ['広角打法', '長打力', '盗塁'],
        scoutingPoint: '広角に打ち分けるアベレージヒッター。ここ一番での勝負強さに注目。',
    },
}

export const todayGamesFixture: TodayGamesResponse = {
    games: [
        {
            gamePk: 824318,
            mode: 'live',
            gameDateUtc: '2026-08-20T00:40:00Z',
            homeTeamId: 115,
            homeTeamName: 'Colorado Rockies',
            homeScore: 2,
            awayTeamId: 119,
            awayTeamName: 'Los Angeles Dodgers',
            awayScore: 4,
            recommended: true,
        },
    ],
}

export const liveFixture: LiveGameResponse = {
    gamePk: 824318,
    mode: 'live',
    pollIntervalHintMs: 7000,
    inning: 7,
    isTopInning: false,
    outs: 1,
    balls: 2,
    strikes: 1,
    runners: { first: true, second: false, third: true },
    homeScore: 2,
    homeTeamName: 'Colorado Rockies',
    awayScore: 4,
    awayTeamName: 'Los Angeles Dodgers',
    currentPitcher: pitchingCard,
    currentBatter: battingCard,
    nextBatters: [nextBatter],
    defaultTappableCard: 'batter',
    stale: false,
}

export const previewFixture: LiveGameResponse = {
    ...liveFixture,
    mode: 'preview',
    pollIntervalHintMs: 120000,
    outs: 0,
    balls: 0,
    strikes: 0,
    runners: { first: false, second: false, third: false },
    currentBatter: null,
    nextBatters: [],
}

export const finalFixture: LiveGameResponse = {
    ...liveFixture,
    mode: 'final',
    pollIntervalHintMs: null,
    currentPitcher: null,
    currentBatter: null,
    nextBatters: [],
    defaultTappableCard: null,
}

export const staleFixture: LiveGameResponse = {
    ...liveFixture,
    stale: true,
}

export const rosterFixture: RosterResponse = {
    team: 'dodgers',
    players: [pitchingCard, nextBatter],
}

export const mlbHandlers = {
    todayGames: (fixture: TodayGamesResponse = todayGamesFixture) =>
        http.get('/api/mlb/games/today', () => HttpResponse.json(fixture)),
    liveGame: (fixture: LiveGameResponse = liveFixture) =>
        http.get('/api/mlb/games/:gamePk/live', () => HttpResponse.json(fixture)),
    roster: (fixture: RosterResponse = rosterFixture) =>
        http.get('/api/mlb/roster/:team', () => HttpResponse.json(fixture)),
}
