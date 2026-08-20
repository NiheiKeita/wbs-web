import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbCurrentMatchup } from '.'
import { liveFixture } from '@/msw/handlers/mlb'

const meta: Meta<typeof MlbCurrentMatchup> = {
    title: 'components/MlbCurrentMatchup',
    component: MlbCurrentMatchup,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Default: Story = {
    render() {
        return <MlbCurrentMatchup pitcher={liveFixture.currentPitcher} batter={liveFixture.currentBatter} />
    },
}
