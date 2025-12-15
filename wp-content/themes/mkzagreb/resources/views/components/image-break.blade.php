@props([
    'imageLeft' => '',
    'imageRight' => '',
    'captionLeft' => '',
    'captionRight' => '',
])

<div class="image-break" x-data="imageParallax()" x-init="init()">
    <div class="image-break__item">
        <img src="{{ $imageLeft }}" alt="" class="image-break__image" :style="leftStyle">
        @if ($captionLeft)
            <span class="image-break__caption">{!! $captionLeft !!}</span>
        @endif
    </div>
    <div class="image-break__item">
        <img src="{{ $imageRight }}" alt="" class="image-break__image" :style="rightStyle">
        @if ($captionRight)
            <span class="image-break__caption">{!! $captionRight !!}</span>
        @endif
    </div>
</div>

@once
@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('imageParallax', () => ({
            progress: 0,
            leftStyle: 'transform: translateY(0%)',
            rightStyle: 'transform: translateY(-20%)',
            init() {
                this.updateProgress()
                this.bindScroll()
                window.addEventListener('resize', () => this.updateProgress(), { passive: true })
            },
            bindScroll() {
                if (window.lenis) {
                    window.lenis.on('scroll', () => this.updateProgress())
                } else {
                    document.addEventListener('DOMContentLoaded', () => {
                        if (window.lenis) {
                            window.lenis.on('scroll', () => this.updateProgress())
                        } else {
                            window.addEventListener('scroll', () => this.updateProgress(), { passive: true })
                        }
                    })
                }
            },
            updateProgress() {
                const rect = this.$el.getBoundingClientRect()
                const windowHeight = window.innerHeight
                const start = windowHeight
                const end = -rect.height
                this.progress = Math.max(0, Math.min(1, (start - rect.top) / (start - end)))
                const leftY = -20 * this.progress
                const rightY = -20 + (20 * this.progress)
                this.leftStyle = `transform: translateY(${leftY}%)`
                this.rightStyle = `transform: translateY(${rightY}%)`
            }
        }))
    })
</script>
@endpush
@endonce
