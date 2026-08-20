import { Meta, StoryObj } from '@storybook/react-vite'
import { MlbPitchBreakDiagram } from '.'

const meta: Meta<typeof MlbPitchBreakDiagram> = {
    title: 'components/MlbPitchBreakDiagram',
    component: MlbPitchBreakDiagram,
    tags: ['autodocs'],
}
export default meta

type Story = StoryObj<typeof meta>

export const Default: Story = {
    render() {
        return (
            <MlbPitchBreakDiagram
                pitchTypes={[
                    { code: 'FF', name: 'フォーシーム', breakGlyph: '→', count: 40 },
                    { code: 'ST', name: 'スイーパー', breakGlyph: '→→→', count: 20 },
                    { code: 'SP', name: 'スプリット', breakGlyph: '↓↓↓', count: 12 },
                    { code: 'CU', name: 'カーブ', breakGlyph: '↘', count: 8 },
                    { code: 'SI', name: 'シンカー', breakGlyph: '↙', count: 5 },
                ]}
            />
        )
    },
}

export const Empty: Story = {
    render() {
        return <MlbPitchBreakDiagram pitchTypes={[]} />
    },
}
