import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbPlayerCard } from '.'

const meta: Meta<typeof MlbPlayerCard> = {
    title: 'components/MlbPlayerCard',
    component: MlbPlayerCard,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Pitcher: Story = {
    render() {
        return (
            <MlbPlayerCard
                player={{
                    id: 621111,
                    fullName: 'Edwin Díaz',
                    jerseyNumber: '39',
                    position: 'P',
                    batSide: 'R',
                    pitchHand: 'R',
                    cardType: 'pitcher',
                    batterStats: null,
                    pitcherStats: { velocity: 'S', control: 'B', stamina: 'D', pitchTypes: [] },
                    photoUrl: '',
                    teamCityLabel: 'LOS ANGELES',
                    flavor: {
                        positionLabel: 'CLOSER',
                        throwsBatsLabel: '右投右打',
                        archetypeLabel: 'CLOSER',
                        specialAbilityLabel: '守護神',
                        abilityTags: ['奪三振', 'ノビ◎', '対ピンチ○'],
                        scoutingPoint: '終盤に登場する抑え。速球と空振りの多さに注目。',
                    },
                }}
            />
        )
    },
}

export const Batter: Story = {
    render() {
        return (
            <MlbPlayerCard
                player={{
                    id: 605141,
                    fullName: 'Mookie Betts',
                    jerseyNumber: '50',
                    position: 'SS',
                    batSide: 'R',
                    pitchHand: 'R',
                    cardType: 'batter',
                    batterStats: { meet: 'A', power: 'A', speed: 'A', eye: 'A', vsLeft: 'A', vsRight: 'A' },
                    pitcherStats: null,
                    photoUrl: '',
                    teamCityLabel: 'LOS ANGELES',
                    flavor: {
                        positionLabel: '遊撃手',
                        throwsBatsLabel: '右投右打',
                        archetypeLabel: 'CONTACT HITTER',
                        specialAbilityLabel: null,
                        abilityTags: ['広角打法', '長打力', '盗塁'],
                        scoutingPoint: '広角に打ち分けるアベレージヒッター。ここ一番での勝負強さに注目。',
                    },
                }}
            />
        )
    },
}
