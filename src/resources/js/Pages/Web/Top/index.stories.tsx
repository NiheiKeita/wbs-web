import { Meta, StoryObj } from '@storybook/react-vite'
import { Top } from '.'

const meta: Meta<typeof Top> = {
    title: 'views/Web/Top',
    component: Top,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Default: Story = {
    render() {
        return <Top />
    },
}
