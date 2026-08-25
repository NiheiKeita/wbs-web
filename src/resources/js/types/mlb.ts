export type GameMode = 'preview' | 'live' | 'final'

export type ScheduleGameSummary = {
    gamePk: number
    mode: GameMode
    gameDateUtc: string
    homeTeamId: number
    homeTeamName: string
    homeScore: number
    awayTeamId: number
    awayTeamName: string
    awayScore: number
    recommended: boolean
}

export type TodayGamesResponse = {
    games: ScheduleGameSummary[]
}

export type Runners = {
    first: boolean
    second: boolean
    third: boolean
}

export type BatterStats = {
    meet: string
    power: string
    speed: string
    eye: string
    vsLeft: string
    vsRight: string
}

export type PitchTypeUsage = {
    code: string
    name: string
    breakGlyph: string
    count: number
}

export type PitcherStats = {
    velocity: string | null
    control: string
    stamina: string
    pitchTypes: PitchTypeUsage[]
}

export type PlayerFlavor = {
    positionLabel: string
    throwsBatsLabel: string
    archetypeLabel: string
    specialAbilityLabel: string | null
    abilityTags: string[]
    scoutingPoint: string
}

export type PlayerCard = {
    id: number
    fullName: string
    jerseyNumber: string | null
    position: string
    batSide: string
    pitchHand: string
    cardType: 'batter' | 'pitcher'
    batterStats: BatterStats | null
    pitcherStats: PitcherStats | null
    photoUrl: string
    teamCityLabel: string
    flavor: PlayerFlavor
}

export type LiveGameResponse = {
    gamePk: number
    mode: GameMode
    pollIntervalHintMs: number | null
    inning: number
    isTopInning: boolean
    outs: number
    balls: number
    strikes: number
    runners: Runners
    homeScore: number
    homeTeamName: string
    awayScore: number
    awayTeamName: string
    currentPitcher: PlayerCard | null
    currentBatter: PlayerCard | null
    nextBatters: PlayerCard[]
    defaultTappableCard: 'pitcher' | 'batter' | null
    stale: boolean
}

export type RosterResponse = {
    team: string
    players: PlayerCard[]
}
