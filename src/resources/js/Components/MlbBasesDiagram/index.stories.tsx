import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbBasesDiagram } from '.'

const meta: Meta<typeof MlbBasesDiagram> = {
    title: 'components/MlbBasesDiagram',
    component: MlbBasesDiagram,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Empty: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: false, second: false, third: false }} />
    },
}

export const FirstOnly: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: true, second: false, third: false }} />
    },
}

export const SecondOnly: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: false, second: true, third: false }} />
    },
}

export const ThirdOnly: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: false, second: false, third: true }} />
    },
}

export const FirstAndSecond: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: true, second: true, third: false }} />
    },
}

export const FirstAndThird: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: true, second: false, third: true }} />
    },
}

export const SecondAndThird: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: false, second: true, third: true }} />
    },
}

export const Loaded: Story = {
    render() {
        return <MlbBasesDiagram runners={{ first: true, second: true, third: true }} />
    },
}
