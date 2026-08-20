import { Meta, StoryObj } from '@storybook/react-vite'
import { Mlb } from '.'
import { mlbHandlers, liveFixture, previewFixture, finalFixture } from '@/msw/handlers/mlb'

const meta: Meta<typeof Mlb> = {
    title: 'views/Web/Mlb',
    component: Mlb,
    tags: ['autodocs'],
    parameters: {
        msw: {
            handlers: [mlbHandlers.todayGames(), mlbHandlers.liveGame()],
        },
    },
}
export default meta

type Story = StoryObj<typeof meta>

export const Live: Story = {
    parameters: {
        msw: { handlers: [mlbHandlers.todayGames(), mlbHandlers.liveGame(liveFixture)] },
    },
}

export const Preview: Story = {
    parameters: {
        msw: { handlers: [mlbHandlers.todayGames(), mlbHandlers.liveGame(previewFixture)] },
    },
}

export const Final: Story = {
    parameters: {
        msw: { handlers: [mlbHandlers.todayGames(), mlbHandlers.liveGame(finalFixture)] },
    },
}
