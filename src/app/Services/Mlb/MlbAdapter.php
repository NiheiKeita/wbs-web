<?php

namespace App\Services\Mlb;

use App\Services\Mlb\Data\GameMode;
use App\Services\Mlb\Data\LiveGameData;
use App\Services\Mlb\Data\PlayerCard;
use App\Services\Mlb\Data\Runners;

class MlbAdapter implements MlbAdapterInterface
{
    public function __construct(
        private readonly MlbApiClient $client,
        private readonly TodayGameResolver $todayGameResolver,
        private readonly PowaproStatMapper $statMapper,
        private readonly OhtaniCardSelector $ohtaniCardSelector,
        private readonly PlayerFlavorMapper $flavorMapper,
    ) {
    }

    /** @return \App\Services\Mlb\Data\ScheduleGame[] */
    public function getTodayGames(): array
    {
        $games = [];

        foreach ([config('services.mlb.dodgers_team_id'), config('services.mlb.padres_team_id')] as $teamId) {
            $game = $this->todayGameResolver->resolveForTeam((int) $teamId);
            if ($game !== null && !isset($games[$game->gamePk])) {
                $games[$game->gamePk] = $game;
            }
        }

        return array_values($games);
    }

    /** @return PlayerCard[] */
    public function getTeamRoster(int $teamId, string $teamName): array
    {
        $response = $this->client->getRoster($teamId);
        $teamCityLabel = TeamCityLabel::from($teamName);
        $players = [];

        foreach ($response['roster'] ?? [] as $entry) {
            $person = $entry['person'] ?? [];
            if (!isset($person['id'])) {
                continue;
            }

            $positionAbbr = $entry['position']['abbreviation'] ?? '';
            $cardType = $positionAbbr === 'P' ? 'pitcher' : 'batter';

            $batSide = $person['batSide']['code'] ?? '';
            $pitchHand = $person['pitchHand']['code'] ?? '';

            $batterStats = null;
            $pitcherStats = null;
            $flavor = null;

            if ($cardType === 'pitcher') {
                $seasonStat = $this->resolveSeasonStat($person, 'pitching');
                $pitcherStats = $this->statMapper->mapPitcherStats($seasonStat, [], []);
                $flavor = $this->flavorMapper->forPitcher($positionAbbr, $pitchHand, $batSide, $seasonStat, $pitcherStats);
            } else {
                $seasonStat = $this->resolveSeasonStat($person, 'hitting');
                $batterStats = $this->statMapper->mapBatterStats($seasonStat);
                $flavor = $this->flavorMapper->forBatter($positionAbbr, $pitchHand, $batSide, $seasonStat, $batterStats);
            }

            $players[] = new PlayerCard(
                id: (int) $person['id'],
                fullName: $person['fullName'] ?? '',
                jerseyNumber: $entry['jerseyNumber'] ?? $person['primaryNumber'] ?? null,
                position: $positionAbbr,
                batSide: $batSide,
                pitchHand: $pitchHand,
                cardType: $cardType,
                batterStats: $batterStats,
                pitcherStats: $pitcherStats,
                photoUrl: MlbHeadshotUrl::forPlayer((int) $person['id']),
                teamCityLabel: $teamCityLabel,
                flavor: $flavor,
            );
        }

        return $players;
    }

    public function getLiveGame(int $gamePk): LiveGameData
    {
        $feed = $this->client->getLiveFeed($gamePk);

        $mode = GameMode::fromAbstractGameState($feed['gameData']['status']['abstractGameState'] ?? 'Preview');
        $linescore = $feed['liveData']['linescore'] ?? [];

        $homeTeamId = (int) ($feed['gameData']['teams']['home']['id'] ?? 0);

        $currentPitcherId = $linescore['defense']['pitcher']['id'] ?? null;
        $currentBatterId = $linescore['offense']['batter']['id'] ?? null;
        $onDeckId = $linescore['offense']['onDeck']['id'] ?? null;
        $inHoleId = $linescore['offense']['inHole']['id'] ?? null;

        if ($mode === GameMode::Preview) {
            $currentPitcherId = $this->probablePitcherIdForOurTeam($feed, $homeTeamId);
        }

        $currentPitcher = $currentPitcherId !== null ? $this->buildPlayerCard($feed, (int) $currentPitcherId, 'pitcher') : null;
        $currentBatter = $currentBatterId !== null ? $this->buildPlayerCard($feed, (int) $currentBatterId, 'batter') : null;

        $nextBatters = [];
        foreach ([$onDeckId, $inHoleId] as $id) {
            if ($id !== null) {
                $nextBatters[] = $this->buildPlayerCard($feed, (int) $id, 'batter');
            }
        }

        $runners = $this->resolveRunners($feed);

        return new LiveGameData(
            gamePk: $gamePk,
            mode: $mode,
            inning: (int) ($linescore['currentInning'] ?? 0),
            isTopInning: (bool) ($linescore['isTopInning'] ?? true),
            outs: (int) ($linescore['outs'] ?? 0),
            balls: (int) ($linescore['balls'] ?? 0),
            strikes: (int) ($linescore['strikes'] ?? 0),
            runners: $runners,
            homeScore: (int) ($linescore['teams']['home']['runs'] ?? 0),
            homeTeamName: $feed['gameData']['teams']['home']['name'] ?? '',
            awayScore: (int) ($linescore['teams']['away']['runs'] ?? 0),
            awayTeamName: $feed['gameData']['teams']['away']['name'] ?? '',
            currentPitcher: $currentPitcher,
            currentBatter: $currentBatter,
            nextBatters: $nextBatters,
            defaultTappableCard: $this->ohtaniCardSelector->resolve(
                $currentPitcherId !== null ? (int) $currentPitcherId : null,
                $currentBatterId !== null ? (int) $currentBatterId : null,
            ),
            stale: false,
        );
    }

    /**
     * @param array<string, mixed> $feed
     */
    private function probablePitcherIdForOurTeam(array $feed, int $homeTeamId): ?int
    {
        $dodgersId = (int) config('services.mlb.dodgers_team_id');
        $padresId = (int) config('services.mlb.padres_team_id');
        $ourTeamIsHome = in_array($homeTeamId, [$dodgersId, $padresId], true);

        $probable = $feed['gameData']['probablePitchers'] ?? [];
        $side = $ourTeamIsHome ? 'home' : 'away';

        return isset($probable[$side]['id']) ? (int) $probable[$side]['id'] : null;
    }

    /**
     * @param array<string, mixed> $feed
     */
    private function resolveRunners(array $feed): Runners
    {
        $matchup = $feed['liveData']['plays']['currentPlay']['matchup'] ?? [];

        return new Runners(
            first: isset($matchup['postOnFirst']),
            second: isset($matchup['postOnSecond']),
            third: isset($matchup['postOnThird']),
        );
    }

    /**
     * @param array<string, mixed> $feed
     */
    private function buildPlayerCard(array $feed, int $playerId, string $cardType): PlayerCard
    {
        $playerInfo = $feed['gameData']['players']["ID{$playerId}"] ?? [];
        $boxscorePlayer = $this->findBoxscorePlayer($feed, $playerId);

        $fullName = $playerInfo['fullName'] ?? $boxscorePlayer['person']['fullName'] ?? '';
        $jerseyNumber = $boxscorePlayer['jerseyNumber'] ?? $playerInfo['primaryNumber'] ?? null;
        $position = $boxscorePlayer['position']['abbreviation'] ?? $playerInfo['primaryPosition']['abbreviation'] ?? '';
        $batSide = $playerInfo['batSide']['code'] ?? '';
        $pitchHand = $playerInfo['pitchHand']['code'] ?? '';

        $batterStats = null;
        $pitcherStats = null;
        $flavor = null;

        if ($cardType === 'pitcher') {
            $seasonStat = $boxscorePlayer['seasonStats']['pitching'] ?? [];
            [$fastballSpeeds, $pitchTypeCounts] = $this->collectPitchHistory($feed, $playerId);
            $pitcherStats = $this->statMapper->mapPitcherStats($seasonStat, $fastballSpeeds, $pitchTypeCounts);
            $flavor = $this->flavorMapper->forPitcher($position, $pitchHand, $batSide, $seasonStat, $pitcherStats);
        } else {
            $seasonStat = $boxscorePlayer['seasonStats']['batting'] ?? [];
            $batterStats = $this->statMapper->mapBatterStats($seasonStat);
            $flavor = $this->flavorMapper->forBatter($position, $pitchHand, $batSide, $seasonStat, $batterStats);
        }

        return new PlayerCard(
            id: $playerId,
            fullName: $fullName,
            jerseyNumber: $jerseyNumber,
            position: $position,
            batSide: $batSide,
            pitchHand: $pitchHand,
            cardType: $cardType,
            batterStats: $batterStats,
            pitcherStats: $pitcherStats,
            photoUrl: MlbHeadshotUrl::forPlayer($playerId),
            teamCityLabel: TeamCityLabel::from($this->resolvePlayerTeamName($feed, $boxscorePlayer)),
            flavor: $flavor,
        );
    }

    /**
     * @param array<string, mixed> $feed
     * @param array<string, mixed> $boxscorePlayer
     */
    private function resolvePlayerTeamName(array $feed, array $boxscorePlayer): string
    {
        $parentTeamId = $boxscorePlayer['parentTeamId'] ?? null;
        $homeTeam = $feed['gameData']['teams']['home'] ?? [];
        $awayTeam = $feed['gameData']['teams']['away'] ?? [];

        if ($parentTeamId !== null && (int) $parentTeamId === (int) ($homeTeam['id'] ?? -1)) {
            return $homeTeam['name'] ?? '';
        }

        if ($parentTeamId !== null && (int) $parentTeamId === (int) ($awayTeam['id'] ?? -1)) {
            return $awayTeam['name'] ?? '';
        }

        return $homeTeam['name'] ?? '';
    }

    /**
     * @param array<string, mixed> $person
     * @return array<string, mixed>
     */
    private function resolveSeasonStat(array $person, string $group): array
    {
        foreach ($person['stats'] ?? [] as $statBlock) {
            if (($statBlock['group']['displayName'] ?? '') !== $group) {
                continue;
            }

            $splits = $statBlock['splits'] ?? [];
            if (count($splits) === 0) {
                return [];
            }

            usort(
                $splits,
                fn (array $a, array $b) => $this->sampleSize($b['stat'] ?? [], $group) <=> $this->sampleSize($a['stat'] ?? [], $group)
            );

            return $splits[0]['stat'] ?? [];
        }

        return [];
    }

    /**
     * @param array<string, mixed> $stat
     */
    private function sampleSize(array $stat, string $group): float
    {
        return $group === 'pitching'
            ? (float) ($stat['inningsPitched'] ?? 0)
            : (float) ($stat['atBats'] ?? 0);
    }

    /**
     * @param array<string, mixed> $feed
     * @return array<string, mixed>
     */
    private function findBoxscorePlayer(array $feed, int $playerId): array
    {
        $key = "ID{$playerId}";
        $homePlayers = $feed['liveData']['boxscore']['teams']['home']['players'] ?? [];
        $awayPlayers = $feed['liveData']['boxscore']['teams']['away']['players'] ?? [];

        return $homePlayers[$key] ?? $awayPlayers[$key] ?? [];
    }

    /**
     * @param array<string, mixed> $feed
     * @return array{0: float[], 1: array<string, int>} [recentFastballSpeeds, pitchTypeCounts]
     */
    private function collectPitchHistory(array $feed, int $pitcherId): array
    {
        $fastballSpeeds = [];
        $pitchTypeCounts = [];

        foreach ($feed['liveData']['plays']['allPlays'] ?? [] as $play) {
            if ((int) ($play['matchup']['pitcher']['id'] ?? 0) !== $pitcherId) {
                continue;
            }

            foreach ($play['playEvents'] ?? [] as $event) {
                if (!($event['isPitch'] ?? false)) {
                    continue;
                }

                $code = $event['details']['type']['code'] ?? null;
                if ($code === null) {
                    continue;
                }

                $pitchTypeCounts[$code] = ($pitchTypeCounts[$code] ?? 0) + 1;

                if (in_array($code, ['FF', 'FT', 'SI'], true)) {
                    $speed = $event['pitchData']['startSpeed'] ?? null;
                    if ($speed !== null) {
                        $fastballSpeeds[] = (float) $speed;
                    }
                }
            }
        }

        return [$fastballSpeeds, $pitchTypeCounts];
    }
}
