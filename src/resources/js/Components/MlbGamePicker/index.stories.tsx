import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbGamePicker } from '.'

const meta: Meta<typeof MlbGamePicker> = {
    title: 'components/MlbGamePicker',
    component: MlbGamePicker,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

const games = [
    {
        gamePk: 1,
        mode: 'live' as const,
        gameDateUtc: '2026-08-20T00:40:00Z',
        homeTeamId: 115,
        homeTeamName: 'Colorado Rockies',
        homeScore: 2,
        awayTeamId: 119,
        awayTeamName: 'Los Angeles Dodgers',
        awayScore: 4,
        recommended: true,
    },
    {
        gamePk: 2,
        mode: 'preview' as const,
        gameDateUtc: '2026-08-20T02:10:00Z',
        homeTeamId: 121,
        homeTeamName: 'New York Mets',
        homeScore: 0,
        awayTeamId: 135,
        awayTeamName: 'San Diego Padres',
        awayScore: 0,
        recommended: false,
    },
]

export const Default: Story = {
    render() {
        return <MlbGamePicker games={games} selectedGamePk={1} onSelect={() => { }} />
    },
}
