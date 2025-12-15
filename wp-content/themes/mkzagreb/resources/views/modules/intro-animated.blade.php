@props(['data'])

@php
    $words = $data['text'] ? explode(' ', $data['text']) : [];
@endphp

@if (!empty($words))
    <section class="intro-section">
        <div class="container mx-auto px-6 py-20">
            <div class="intro-text" x-data="wordReveal()" x-init="init()">
                <p>
                    @foreach ($words as $index => $word)
                        <span class="intro-text__word" :class="isRevealed({{ $index }}) && 'is-visible'">{{ $word }}</span>{{ ' ' }}
                    @endforeach
                </p>
            </div>
        </div>
    </section>

    @once
    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('wordReveal', () => ({
                progress: 0,
                totalWords: 0,
                init() {
                    this.totalWords = this.$el.querySelectorAll('.intro-text__word').length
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
                    const start = windowHeight * 0.9
                    const end = windowHeight * 0.2
                    this.progress = Math.max(0, Math.min(1, (start - rect.top) / (start - end)))
                },
                isRevealed(index) {
                    const wordProgress = this.progress * this.totalWords
                    return wordProgress > index
                }
            }))
        })
    </script>
    @endpush
    @endonce
@endif
