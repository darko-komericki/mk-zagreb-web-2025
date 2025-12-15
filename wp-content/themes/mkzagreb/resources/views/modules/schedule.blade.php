@props(['data'])

@if (!empty($data['groups']))
    <section class="py-20 bg-light">
        <div class="container mx-auto px-6">
            <h2 class="font-tektur text-3xl font-bold text-charcoal-900 mb-12">
                {{ $data['title'] }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($data['groups'] as $group)
                    <x-info-card :title="$group['name']" variant="primary">
                        @if (!empty($group['times']))
                            <ul class="info-card__schedule">
                                @foreach ($group['times'] as $time)
                                    <li>{{ $time }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </x-info-card>
                @endforeach
            </div>
        </div>
    </section>
@endif
