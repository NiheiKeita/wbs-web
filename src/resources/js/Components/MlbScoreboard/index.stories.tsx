import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbScoreboard } from '.'
import { liveFixture, previewFixture, finalFixture } from '@/msw/handlers/mlb'

const meta: Meta<typeof MlbScoreboard> = {
    title: 'components/MlbScoreboard',
    component: MlbScoreboard,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Live: Story = {
    render() {
        return <MlbScoreboard game={liveFixture} />
    },
}

export const Preview: Story = {
    render() {
        return <MlbScoreboard game={previewFixture} />
    },
}

export const Final: Story = {
    render() {
        return <MlbScoreboard game={finalFixture} />
    },
}
