import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbRoster } from '.'
import { mlbHandlers } from '@/msw/handlers/mlb'

const meta: Meta<typeof MlbRoster> = {
    title: 'views/Web/MlbRoster',
    component: MlbRoster,
    tags: ['autodocs'],
    parameters: {
        msw: { handlers: [mlbHandlers.roster()] },
    },
}
export default meta

type Story = StoryObj<typeof meta>

export const Dodgers: Story = {
    render() {
        return <MlbRoster team="dodgers" />
    },
}
