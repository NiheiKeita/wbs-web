import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbBatterCard } from '.'
import { liveFixture } from '@/msw/handlers/mlb'

const meta: Meta<typeof MlbBatterCard> = {
    title: 'components/MlbBatterCard',
    component: MlbBatterCard,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Default: Story = {
    render() {
        return <MlbBatterCard player={liveFixture.currentBatter!} />
    },
}
