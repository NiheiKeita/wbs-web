import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbModeBanner } from '.'

const meta: Meta<typeof MlbModeBanner> = {
    title: 'components/MlbModeBanner',
    component: MlbModeBanner,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Preview: Story = {
    render() {
        return <MlbModeBanner mode="preview" />
    },
}

export const Live: Story = {
    render() {
        return <MlbModeBanner mode="live" />
    },
}

export const Final: Story = {
    render() {
        return <MlbModeBanner mode="final" />
    },
}

export const Stale: Story = {
    render() {
        return <MlbModeBanner mode="live" isStale />
    },
}
