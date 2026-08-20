import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbPitcherCard } from '.'
import { liveFixture } from '@/msw/handlers/mlb'

const meta: Meta<typeof MlbPitcherCard> = {
    title: 'components/MlbPitcherCard',
    component: MlbPitcherCard,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Default: Story = {
    render() {
        return <MlbPitcherCard player={liveFixture.currentPitcher!} />
    },
}
