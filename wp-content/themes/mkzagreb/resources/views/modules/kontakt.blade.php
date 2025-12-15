@props(['data'])

<section class="py-20 bg-light">
    <div class="container mx-auto px-6">
        <h2 class="font-tektur text-3xl font-bold text-charcoal-900 mb-12">
            {{ $data['title'] }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-info-card :title="$data['address']['cardTitle']" variant="primary">
                @if ($data['address']['temporary'])
                    <p>{!! nl2br(e($data['address']['temporary'])) !!}</p>
                @endif
                @if ($data['address']['permanent'])
                    <p class="font-semibold">{!! nl2br(e($data['address']['permanent'])) !!}</p>
                @endif
                @if ($data['address']['note'])
                    <p class="mt-md">{!! nl2br(e($data['address']['note'])) !!}</p>
                @endif
            </x-info-card>

            <x-info-card :title="$data['contacts']['cardTitle']" variant="primary">
                <ul class="info-card__contacts">
                    @foreach ($data['contacts']['persons'] as $person)
                        @if ($person['name'] || $person['phone'])
                            <li>
                                {{ $person['name'] }}
                                @if ($person['phone'])
                                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $person['phone']) }}">{{ $person['phone'] }}</a>
                                @endif
                            </li>
                        @endif
                    @endforeach
                    @if ($data['contacts']['email'])
                        <li><a href="mailto:{{ $data['contacts']['email'] }}">{{ $data['contacts']['email'] }}</a></li>
                    @endif
                </ul>
            </x-info-card>
        </div>
    </div>
</section>
