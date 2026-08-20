import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbNextBatters } from '.'
import { liveFixture } from '@/msw/handlers/mlb'

const meta: Meta<typeof MlbNextBatters> = {
    title: 'components/MlbNextBatters',
    component: MlbNextBatters,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Default: Story = {
    render() {
        return <MlbNextBatters nextBatters={liveFixture.nextBatters} />
    },
}

export const Unavailable: Story = {
    render() {
        return <MlbNextBatters nextBatters={[]} />
    },
}
