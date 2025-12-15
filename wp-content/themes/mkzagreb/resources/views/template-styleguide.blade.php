{{--
  Template Name: Styleguide
--}}

@extends('layouts.app')

@section('content')
  <div class="max-w-(--measure-wide) mx-auto px-(--spacing-lg) py-(--spacing-4xl)">

    {{-- Header --}}
    <header class="mb-(--spacing-5xl)">
      <h1 class="font-tektur text-4xl font-bold leading-tight mb-(--spacing-md)">
        Styleguide
      </h1>
      <p class="font-inter text-lg leading-normal text-gray-600 max-w-(--measure-base)">
        Typography and spacing system based on the Perfect Fourth ratio (1.333),
        inspired by Robert Bringhurst's "The Elements of Typographic Style."
      </p>
    </header>

    {{-- Logo --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-charcoal-200">
        Logo
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-charcoal-600">
        Logo component with positive and negative variants. Color can be customized via props.
      </p>

      <div class="space-y-(--spacing-2xl)">
        {{-- Positive (Default) --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Positive (Default)</h3>
          <div class="p-(--spacing-xl) bg-white border border-charcoal-200 rounded-lg">
            <x-logo class="h-12 w-auto" />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-logo /&gt; or &lt;x-logo variant="positive" /&gt;
          </code>
        </div>

        {{-- Negative --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Negative (For dark backgrounds)</h3>
          <div class="p-(--spacing-xl) bg-charcoal-900 rounded-lg">
            <x-logo variant="negative" class="h-12 w-auto" />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-logo variant="negative" /&gt;
          </code>
        </div>

        {{-- Custom Color --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Custom Color</h3>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-(--spacing-md)">
            <div class="p-(--spacing-lg) bg-white border border-charcoal-200 rounded-lg">
              <x-logo color="text-gold-500" class="h-10 w-auto" />
            </div>
            <div class="p-(--spacing-lg) bg-white border border-charcoal-200 rounded-lg">
              <x-logo color="text-navy-500" class="h-10 w-auto" />
            </div>
            <div class="p-(--spacing-lg) bg-gold-500 rounded-lg">
              <x-logo color="text-charcoal-900" class="h-10 w-auto" />
            </div>
            <div class="p-(--spacing-lg) bg-navy-500 rounded-lg">
              <x-logo color="text-gold-500" class="h-10 w-auto" />
            </div>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-logo color="text-gold-500" /&gt;
          </code>
        </div>

        {{-- Sizes --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Sizes (via class)</h3>
          <div class="flex items-end gap-(--spacing-lg) p-(--spacing-xl) bg-white border border-charcoal-200 rounded-lg">
            <x-logo class="h-6 w-auto" />
            <x-logo class="h-10 w-auto" />
            <x-logo class="h-16 w-auto" />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-logo class="h-6 w-auto" /&gt; | &lt;x-logo class="h-10 w-auto" /&gt; | &lt;x-logo class="h-16 w-auto" /&gt;
          </code>
        </div>
      </div>
    </section>

    {{-- Navigation --}}
    @php
      $navItems = [
        ['label' => 'O klubu', 'url' => '#'],
        ['label' => 'Programi', 'url' => '#'],
        ['label' => 'Natjecanja', 'url' => '#'],
        ['label' => 'Vijesti', 'url' => '#'],
        ['label' => 'Kontakt', 'url' => '#'],
      ];
    @endphp
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-charcoal-200">
        Navigation
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-charcoal-600">
        Responsive navigation with logo, menu items, and animated hamburger toggle on mobile.
        Resize browser to see mobile menu.
      </p>

      <div class="space-y-(--spacing-2xl)">
        {{-- Dark Variant --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Dark Variant (Default)</h3>
          <div class="rounded-lg overflow-hidden">
            <x-navigation variant="dark" :items="$navItems" :static="true" />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-navigation /&gt; or &lt;x-navigation variant="dark" /&gt;
          </code>
        </div>

        {{-- Light Variant --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Light Variant</h3>
          <div class="rounded-lg overflow-hidden border border-charcoal-200">
            <x-navigation variant="light" :items="$navItems" :static="true" />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-navigation variant="light" /&gt;
          </code>
        </div>

        {{-- Transparent Variant --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Transparent Variant (For hero overlays)</h3>
          <div class="rounded-lg overflow-hidden relative">
            <img src="https://picsum.photos/1200/200?random=20" alt="" class="w-full h-32 object-cover">
            <div class="absolute inset-0">
              <x-navigation variant="transparent" :items="$navItems" :static="true" />
            </div>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-navigation variant="transparent" /&gt;
          </code>
        </div>

        {{-- Hamburger Animation --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Hamburger Animation</h3>
          <p class="font-inter text-sm text-charcoal-500 mb-(--spacing-md)">
            Click the hamburger icon to see the animated transition to X. Best viewed on mobile or narrow viewport.
          </p>
          <div class="inline-flex items-center gap-(--spacing-lg) p-(--spacing-md) bg-charcoal-900 rounded-lg">
            <div x-data="{ demo: false }" class="flex items-center gap-4">
              <button
                type="button"
                class="relative w-10 h-10 flex items-center justify-center text-white"
                @click="demo = !demo"
              >
                <div class="w-6 h-5 relative flex flex-col justify-between">
                  <span
                    class="block h-0.5 w-full bg-current transform transition-all duration-300 origin-center"
                    :class="demo ? 'rotate-45 translate-y-[9px]' : ''"
                  ></span>
                  <span
                    class="block h-0.5 w-full bg-current transition-all duration-300"
                    :class="demo ? 'opacity-0 scale-x-0' : ''"
                  ></span>
                  <span
                    class="block h-0.5 w-full bg-current transform transition-all duration-300 origin-center"
                    :class="demo ? '-rotate-45 -translate-y-[9px]' : ''"
                  ></span>
                </div>
              </button>
              <span class="text-white/60 text-sm font-inter" x-text="demo ? 'Open (X)' : 'Closed (☰)'"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- Hero Section --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-charcoal-200">
        Hero Section
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-charcoal-600">
        Full-width hero component with background image, dark overlay, title, subtitle, and CTA button.
      </p>

      <div class="space-y-(--spacing-2xl)">
        {{-- Default Hero --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Default (Full Screen)</h3>
          <div class="rounded-lg overflow-hidden h-96 relative">
            <x-hero
              title="Train Like a<br>Champion"
              subtitle="Join Croatia's premier fencing club and master the art of the blade."
              ctaText="Start Training"
              ctaUrl="#"
              image="https://picsum.photos/1920/1080?random=30"
              height="small"
              class="absolute inset-0"
            />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-hero title="..." subtitle="..." ctaText="..." image="..." /&gt;
          </code>
        </div>

        {{-- Left Aligned --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Left Aligned</h3>
          <div class="rounded-lg overflow-hidden h-96 relative">
            <x-hero
              title="Master the Blade"
              subtitle="Expert coaching for all skill levels."
              ctaText="Learn More"
              image="https://picsum.photos/1920/1080?random=31"
              align="left"
              height="small"
              class="absolute inset-0"
            />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-hero align="left" ... /&gt;
          </code>
        </div>

        {{-- Gradient Overlay --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Gradient Overlay</h3>
          <div class="rounded-lg overflow-hidden h-96 relative">
            <x-hero
              title="50+ Years of<br>Excellence"
              subtitle="A legacy of champions since 1970."
              ctaText="Our History"
              ctaVariant="primary"
              image="https://picsum.photos/1920/1080?random=32"
              overlay="gradient"
              height="small"
              class="absolute inset-0"
            />
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-hero overlay="gradient" ctaVariant="primary" ... /&gt;
          </code>
        </div>

        {{-- With Multiple CTAs --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Multiple CTAs (using slot)</h3>
          <div class="rounded-lg overflow-hidden h-96 relative">
            <x-hero
              title="Ready to Begin?"
              subtitle="Book your free trial session today."
              ctaText="Book Trial"
              image="https://picsum.photos/1920/1080?random=33"
              overlay="darker"
              height="small"
              class="absolute inset-0"
            >
              <a href="#" class="btn btn-base btn-outline btn-outline-light">View Schedule</a>
            </x-hero>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            &lt;x-hero ...&gt;&lt;a class="btn ..."&gt;Secondary CTA&lt;/a&gt;&lt;/x-hero&gt;
          </code>
        </div>
      </div>

      {{-- Props Table --}}
      <div class="mt-(--spacing-2xl)">
        <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Props</h3>
        <div class="overflow-x-auto">
          <table class="w-full font-inter text-sm">
            <thead>
              <tr class="border-b border-charcoal-200">
                <th class="text-left py-2 pr-4 font-semibold">Prop</th>
                <th class="text-left py-2 pr-4 font-semibold">Default</th>
                <th class="text-left py-2 font-semibold">Options</th>
              </tr>
            </thead>
            <tbody class="text-charcoal-600">
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>title</code></td>
                <td class="py-2 pr-4">"Welcome"</td>
                <td class="py-2">String (HTML allowed)</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>subtitle</code></td>
                <td class="py-2 pr-4">null</td>
                <td class="py-2">String</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>ctaText</code></td>
                <td class="py-2 pr-4">null</td>
                <td class="py-2">String</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>ctaUrl</code></td>
                <td class="py-2 pr-4">"#"</td>
                <td class="py-2">URL string</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>ctaVariant</code></td>
                <td class="py-2 pr-4">"accent"</td>
                <td class="py-2">accent, primary, secondary</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>image</code></td>
                <td class="py-2 pr-4">null</td>
                <td class="py-2">Image URL</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>overlay</code></td>
                <td class="py-2 pr-4">"dark"</td>
                <td class="py-2">dark, darker, light, gradient, none</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>align</code></td>
                <td class="py-2 pr-4">"center"</td>
                <td class="py-2">left, center, right</td>
              </tr>
              <tr class="border-b border-charcoal-100">
                <td class="py-2 pr-4"><code>height</code></td>
                <td class="py-2 pr-4">"screen"</td>
                <td class="py-2">screen, large, medium, small</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    {{-- Color Palette --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Color Palette
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-charcoal-600">
        Competitive & Dynamic scheme. Azure blue for trust, gold for achievement, navy for depth, red for action.
      </p>

      <div class="space-y-(--spacing-2xl)">
        {{-- Primary --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Primary — Brand Blue</h3>
          <div class="grid grid-cols-5 md:grid-cols-10 gap-(--spacing-2xs)">
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-50"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">50</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-100"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">100</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-200"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">200</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-300"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">300</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-400"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">400</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-500 ring-2 ring-primary-500 ring-offset-2"></div>
              <p class="font-mono text-xs text-charcoal-900 text-center font-semibold">500</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-600"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">600</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-700"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">700</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-800"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">800</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-primary-900"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">900</p>
            </div>
          </div>
        </div>

        {{-- Navy --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Navy — Secondary</h3>
          <div class="grid grid-cols-5 md:grid-cols-10 gap-(--spacing-2xs)">
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-50"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">50</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-100"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">100</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-200"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">200</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-300"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">300</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-400"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">400</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-500 ring-2 ring-navy-500 ring-offset-2"></div>
              <p class="font-mono text-xs text-charcoal-900 text-center font-semibold">500</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-600"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">600</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-700"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">700</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-800"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">800</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-navy-900"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">900</p>
            </div>
          </div>
        </div>

        {{-- Gold --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Gold — Accent</h3>
          <div class="grid grid-cols-5 md:grid-cols-10 gap-(--spacing-2xs)">
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-50"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">50</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-100"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">100</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-200"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">200</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-300"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">300</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-400"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">400</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-500 ring-2 ring-gold-500 ring-offset-2"></div>
              <p class="font-mono text-xs text-charcoal-900 text-center font-semibold">500</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-600"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">600</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-700"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">700</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-800"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">800</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-gold-900"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">900</p>
            </div>
          </div>
        </div>

        {{-- Charcoal --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Charcoal — Neutrals</h3>
          <div class="grid grid-cols-5 md:grid-cols-10 gap-(--spacing-2xs)">
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-50 ring-1 ring-charcoal-200"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">50</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-100"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">100</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-200"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">200</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-300"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">300</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-400"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">400</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-500"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">500</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-600"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">600</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-700"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">700</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-800 ring-2 ring-charcoal-800 ring-offset-2"></div>
              <p class="font-mono text-xs text-charcoal-900 text-center font-semibold">800</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-charcoal-900"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">900</p>
            </div>
          </div>
        </div>

        {{-- Red --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Red — Action</h3>
          <div class="grid grid-cols-5 md:grid-cols-10 gap-(--spacing-2xs)">
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-50"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">50</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-100"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">100</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-200"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">200</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-300"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">300</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-400"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">400</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-500 ring-2 ring-red-500 ring-offset-2"></div>
              <p class="font-mono text-xs text-charcoal-900 text-center font-semibold">500</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-600"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">600</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-700"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">700</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-800"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">800</p>
            </div>
            <div class="space-y-(--spacing-2xs)">
              <div class="aspect-square rounded bg-red-900"></div>
              <p class="font-mono text-xs text-charcoal-500 text-center">900</p>
            </div>
          </div>
        </div>

        {{-- Semantic Colors --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Semantic Usage</h3>
          <div class="grid grid-cols-2 md:grid-cols-5 gap-(--spacing-md)">
            <div class="p-(--spacing-md) rounded-lg bg-primary-500 text-white">
              <p class="font-inter text-sm font-medium">Primary</p>
              <p class="font-mono text-xs opacity-80">primary-500</p>
            </div>
            <div class="p-(--spacing-md) rounded-lg bg-navy-500 text-white">
              <p class="font-inter text-sm font-medium">Secondary</p>
              <p class="font-mono text-xs opacity-80">navy-500</p>
            </div>
            <div class="p-(--spacing-md) rounded-lg bg-gold-500 text-charcoal-900">
              <p class="font-inter text-sm font-medium">Accent</p>
              <p class="font-mono text-xs opacity-80">gold-500</p>
            </div>
            <div class="p-(--spacing-md) rounded-lg bg-red-500 text-white">
              <p class="font-inter text-sm font-medium">Action/CTA</p>
              <p class="font-mono text-xs opacity-80">red-500</p>
            </div>
            <div class="p-(--spacing-md) rounded-lg bg-charcoal-800 text-white">
              <p class="font-inter text-sm font-medium">Text Dark</p>
              <p class="font-mono text-xs opacity-80">charcoal-800</p>
            </div>
          </div>
        </div>

        {{-- Example Cards --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-sm)">Example Components</h3>
          <div class="grid md:grid-cols-2 gap-(--spacing-lg)">
            {{-- Card Light --}}
            <div class="p-(--spacing-xl) rounded-lg bg-light border border-charcoal-200">
              <h4 class="font-tektur text-xl font-semibold text-charcoal-800 mb-(--spacing-xs)">Competition Results</h4>
              <p class="font-inter text-base text-charcoal-600 mb-(--spacing-md)">View the latest tournament standings and individual achievements.</p>
              <button class="btn btn-base btn-primary">View Results</button>
            </div>
            {{-- Card Dark --}}
            <div class="p-(--spacing-xl) rounded-lg bg-navy-500 text-white">
              <h4 class="font-tektur text-xl font-semibold mb-(--spacing-xs)">Join Our Club</h4>
              <p class="font-inter text-base text-navy-100 mb-(--spacing-md)">Start your fencing journey with expert coaches and modern facilities.</p>
              <button class="btn btn-base btn-accent">Get Started</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- Buttons --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-charcoal-200">
        Buttons
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-charcoal-600">
        Cut corner design evokes precision and blade aesthetics. Combine base class with size and variant.
      </p>

      <div class="space-y-(--spacing-2xl)">
        {{-- Sizes --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Sizes</h3>
          <div class="flex flex-wrap items-center gap-(--spacing-md)">
            <button class="btn btn-sm btn-primary">Small</button>
            <button class="btn btn-base btn-primary">Base</button>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            .btn .btn-sm .btn-primary | .btn .btn-base .btn-primary
          </code>
        </div>

        {{-- Primary --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Primary</h3>
          <div class="flex flex-wrap items-center gap-(--spacing-md)">
            <button class="btn btn-base btn-primary">Primary Button</button>
            <button class="btn btn-base btn-outline btn-outline-primary">Outline Primary</button>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            .btn-primary | .btn-outline .btn-outline-primary
          </code>
        </div>

        {{-- Secondary --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Secondary</h3>
          <div class="flex flex-wrap items-center gap-(--spacing-md)">
            <button class="btn btn-base btn-secondary">Secondary Button</button>
            <button class="btn btn-base btn-outline btn-outline-secondary">Outline Secondary</button>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            .btn-secondary | .btn-outline .btn-outline-secondary
          </code>
        </div>

        {{-- Accent --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Accent (Gold)</h3>
          <div class="flex flex-wrap items-center gap-(--spacing-md)">
            <button class="btn btn-base btn-accent">Accent Button</button>
            <button class="btn btn-base btn-ghost">Ghost Button</button>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            .btn-accent | .btn-ghost
          </code>
        </div>

        {{-- Action --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Action (Red)</h3>
          <div class="flex flex-wrap items-center gap-(--spacing-md)">
            <button class="btn btn-base btn-action">Action Button</button>
            <button class="btn btn-base btn-outline btn-outline-action">Outline Action</button>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            .btn-action | .btn-outline .btn-outline-action
          </code>
        </div>

        {{-- On Dark Background --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">On Dark Background</h3>
          <div class="flex flex-wrap items-center gap-(--spacing-md) p-(--spacing-xl) bg-navy-600 rounded-lg">
            <button class="btn btn-base btn-primary">Primary</button>
            <button class="btn btn-base btn-action">Action</button>
            <button class="btn btn-base btn-accent">Accent</button>
            <button class="btn btn-base btn-outline btn-outline-light">Outline Light</button>
          </div>
          <code class="block font-mono text-sm text-charcoal-500 mt-(--spacing-sm)">
            .btn-outline .btn-outline-light (for dark backgrounds)
          </code>
        </div>

        {{-- Button Group Example --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-charcoal-500 mb-(--spacing-md)">Usage Example</h3>
          <div class="p-(--spacing-xl) bg-charcoal-50 rounded-lg">
            <h4 class="font-tektur text-xl font-semibold text-charcoal-800 mb-(--spacing-xs)">Ready to Start Fencing?</h4>
            <p class="font-inter text-base text-charcoal-600 mb-(--spacing-lg)">Join Zagreb's premier fencing club and train with champions.</p>
            <div class="flex flex-wrap gap-(--spacing-sm)">
              <a href="#" class="btn btn-base btn-primary">Join Now</a>
              <a href="#" class="btn btn-base btn-outline btn-outline-secondary">Learn More</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- Type Scale --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-charcoal-200">
        Type Scale
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-gray-600">
        Perfect Fourth (4:3) ratio creates a harmonious progression. Each step multiplies by 1.333.
      </p>

      <div class="space-y-(--spacing-lg)">
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-5xl</code>
          <span class="text-5xl font-tektur leading-none">5.61rem / 90px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-4xl</code>
          <span class="text-4xl font-tektur leading-none">4.209rem / 67px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-3xl</code>
          <span class="text-3xl font-tektur leading-none">3.157rem / 51px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-2xl</code>
          <span class="text-2xl font-tektur leading-none">2.369rem / 38px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-xl</code>
          <span class="text-xl font-tektur leading-none">1.777rem / 28px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-lg</code>
          <span class="text-lg font-inter leading-none">1.333rem / 21px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-base</code>
          <span class="text-base font-inter leading-none">1rem / 16px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-sm</code>
          <span class="text-sm font-inter leading-none">0.75rem / 12px</span>
        </div>
        <div class="flex items-baseline gap-(--spacing-lg) pb-(--spacing-sm) border-b border-gray-100">
          <code class="font-mono text-sm text-gray-500 w-24 shrink-0">text-xs</code>
          <span class="text-xs font-inter leading-none">0.5625rem / 9px</span>
        </div>
      </div>
    </section>

    {{-- Font Families --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Font Families
      </h2>

      <div class="grid gap-(--spacing-2xl)">
        {{-- Tektur --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-gray-500 mb-(--spacing-sm)">
            Tektur — Display / Headings
          </h3>
          <p class="font-tektur text-3xl leading-snug mb-(--spacing-md)">
            The quick brown fox jumps over the lazy dog
          </p>
          <p class="font-tektur text-xl leading-normal text-gray-700">
            ABCDEFGHIJKLMNOPQRSTUVWXYZ<br>
            abcdefghijklmnopqrstuvwxyz<br>
            0123456789
          </p>
        </div>

        {{-- Inter --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-gray-500 mb-(--spacing-sm)">
            Inter — Body / UI
          </h3>
          <p class="font-inter text-xl leading-snug mb-(--spacing-md)">
            The quick brown fox jumps over the lazy dog
          </p>
          <p class="font-inter text-base leading-normal text-gray-700">
            ABCDEFGHIJKLMNOPQRSTUVWXYZ<br>
            abcdefghijklmnopqrstuvwxyz<br>
            0123456789
          </p>
        </div>
      </div>
    </section>

    {{-- Font Weights --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Font Weights
      </h2>

      <div class="grid md:grid-cols-2 gap-(--spacing-2xl)">
        {{-- Inter Weights --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-gray-500 mb-(--spacing-md)">Inter (100–900)</h3>
          <div class="space-y-(--spacing-xs)">
            <p class="font-inter text-xl font-thin">Thin 100</p>
            <p class="font-inter text-xl font-extralight">Extralight 200</p>
            <p class="font-inter text-xl font-light">Light 300</p>
            <p class="font-inter text-xl font-normal">Regular 400</p>
            <p class="font-inter text-xl font-medium">Medium 500</p>
            <p class="font-inter text-xl font-semibold">Semibold 600</p>
            <p class="font-inter text-xl font-bold">Bold 700</p>
            <p class="font-inter text-xl font-extrabold">Extrabold 800</p>
            <p class="font-inter text-xl font-black">Black 900</p>
          </div>
        </div>

        {{-- Tektur Weights --}}
        <div>
          <h3 class="font-inter text-sm font-medium text-gray-500 mb-(--spacing-md)">Tektur (400–900)</h3>
          <div class="space-y-(--spacing-xs)">
            <p class="font-tektur text-xl font-normal">Regular 400</p>
            <p class="font-tektur text-xl font-medium">Medium 500</p>
            <p class="font-tektur text-xl font-semibold">Semibold 600</p>
            <p class="font-tektur text-xl font-bold">Bold 700</p>
            <p class="font-tektur text-xl font-extrabold">Extrabold 800</p>
            <p class="font-tektur text-xl font-black">Black 900</p>
          </div>
        </div>
      </div>
    </section>

    {{-- Line Heights --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Line Heights
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-gray-600">
        Bringhurst recommends 1.4–1.6 for body text. Tighter leading suits headings;
        looser leading aids readability for small or wide text.
      </p>

      <div class="grid gap-(--spacing-xl)">
        <div>
          <code class="font-mono text-sm text-gray-500">leading-tight (1.15)</code>
          <p class="font-inter text-lg leading-tight mt-(--spacing-xs) max-w-(--measure-base) bg-gray-50 p-(--spacing-md)">
            Typography exists to honor content. Good typography reveals the content clearly,
            making the act of reading effortless.
          </p>
        </div>
        <div>
          <code class="font-mono text-sm text-gray-500">leading-snug (1.3)</code>
          <p class="font-inter text-lg leading-snug mt-(--spacing-xs) max-w-(--measure-base) bg-gray-50 p-(--spacing-md)">
            Typography exists to honor content. Good typography reveals the content clearly,
            making the act of reading effortless.
          </p>
        </div>
        <div>
          <code class="font-mono text-sm text-gray-500">leading-normal (1.5)</code>
          <p class="font-inter text-lg leading-normal mt-(--spacing-xs) max-w-(--measure-base) bg-gray-50 p-(--spacing-md)">
            Typography exists to honor content. Good typography reveals the content clearly,
            making the act of reading effortless.
          </p>
        </div>
        <div>
          <code class="font-mono text-sm text-gray-500">leading-relaxed (1.65)</code>
          <p class="font-inter text-lg leading-relaxed mt-(--spacing-xs) max-w-(--measure-base) bg-gray-50 p-(--spacing-md)">
            Typography exists to honor content. Good typography reveals the content clearly,
            making the act of reading effortless.
          </p>
        </div>
        <div>
          <code class="font-mono text-sm text-gray-500">leading-loose (1.8)</code>
          <p class="font-inter text-lg leading-loose mt-(--spacing-xs) max-w-(--measure-base) bg-gray-50 p-(--spacing-md)">
            Typography exists to honor content. Good typography reveals the content clearly,
            making the act of reading effortless.
          </p>
        </div>
      </div>
    </section>

    {{-- Measure --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Measure (Line Length)
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-gray-600">
        Bringhurst: 45–75 characters per line is ideal. 66 characters is often cited as optimal.
      </p>

      <div class="space-y-(--spacing-xl)">
        <div>
          <code class="font-mono text-sm text-gray-500">max-w-(--measure-narrow) — 45ch</code>
          <p class="font-inter text-base leading-normal mt-(--spacing-xs) max-w-(--measure-narrow) bg-gray-50 p-(--spacing-md)">
            Anything from 45 to 75 characters is widely regarded as a satisfactory length of line
            for a single-column page set in a serifed text face in a text size.
          </p>
        </div>
        <div>
          <code class="font-mono text-sm text-gray-500">max-w-(--measure-base) — 66ch</code>
          <p class="font-inter text-base leading-normal mt-(--spacing-xs) max-w-(--measure-base) bg-gray-50 p-(--spacing-md)">
            Anything from 45 to 75 characters is widely regarded as a satisfactory length of line
            for a single-column page set in a serifed text face in a text size.
          </p>
        </div>
        <div>
          <code class="font-mono text-sm text-gray-500">max-w-(--measure-wide) — 75ch</code>
          <p class="font-inter text-base leading-normal mt-(--spacing-xs) max-w-(--measure-wide) bg-gray-50 p-(--spacing-md)">
            Anything from 45 to 75 characters is widely regarded as a satisfactory length of line
            for a single-column page set in a serifed text face in a text size.
          </p>
        </div>
      </div>
    </section>

    {{-- Spacing Scale --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Spacing Scale
      </h2>
      <p class="font-inter text-base leading-relaxed mb-(--spacing-2xl) max-w-(--measure-base) text-gray-600">
        Spacing uses the same Perfect Fourth ratio to maintain visual harmony with typography.
      </p>

      <div class="space-y-(--spacing-sm)">
        @php
          $spacings = [
            ['3xs', '0.25rem', '4px'],
            ['2xs', '0.375rem', '6px'],
            ['xs', '0.5rem', '8px'],
            ['sm', '0.75rem', '12px'],
            ['md', '1rem', '16px'],
            ['lg', '1.333rem', '21px'],
            ['xl', '1.777rem', '28px'],
            ['2xl', '2.369rem', '38px'],
            ['3xl', '3.157rem', '51px'],
            ['4xl', '4.209rem', '67px'],
            ['5xl', '5.61rem', '90px'],
            ['6xl', '7.478rem', '120px'],
          ];
        @endphp

        @foreach($spacings as $spacing)
          <div class="flex items-center gap-(--spacing-md)">
            <code class="font-mono text-sm text-gray-500 w-32 shrink-0">--spacing-{{ $spacing[0] }}</code>
            <div class="w-(--spacing-{{ $spacing[0] }}) h-(--spacing-md) bg-blue-500 shrink-0"></div>
            <span class="font-inter text-sm text-gray-600">{{ $spacing[1] }} / {{ $spacing[2] }}</span>
          </div>
        @endforeach
      </div>
    </section>

    {{-- Prose Example --}}
    <section class="mb-(--spacing-5xl)">
      <h2 class="font-tektur text-2xl font-semibold leading-tight mb-(--spacing-xl) pb-(--spacing-xs) border-b border-gray-200">
        Prose Example
      </h2>

      <article class="max-w-(--measure-base)">
        <h1 class="font-tektur text-3xl font-bold leading-tight mb-(--spacing-md)">
          The Elements of Typographic Style
        </h1>
        <p class="font-inter text-lg leading-relaxed text-gray-600 mb-(--spacing-xl)">
          Notes on rhythm, proportion, and harmony in typography.
        </p>

        <h2 class="font-tektur text-xl font-semibold leading-tight mt-(--spacing-2xl) mb-(--spacing-md)">
          Rhythm & Proportion
        </h2>
        <p class="font-inter text-base leading-relaxed mb-(--spacing-md)">
          Space in typography is like time in music. It is infinitely divisible, but a few proportions
          are more useful than others. The typographer's task is to find and use the proportions that
          give rhythm to the page.
        </p>
        <p class="font-inter text-base leading-relaxed mb-(--spacing-md)">
          Vertical space is metered in a different way from horizontal space. The typographer must
          learn to see—and others must learn to see through the typographer's eyes—the invisible
          grid of leading and spacing that gives the page its structure.
        </p>

        <h2 class="font-tektur text-xl font-semibold leading-tight mt-(--spacing-2xl) mb-(--spacing-md)">
          Harmony & Counterpoint
        </h2>
        <p class="font-inter text-base leading-relaxed mb-(--spacing-md)">
          When everything happens at once, nothing happens. When everything is interesting, nothing
          is interesting. Harmony and counterpoint give life to the page. They create areas of tension
          and repose, movement and stillness.
        </p>

        <blockquote class="font-inter text-lg leading-relaxed italic text-gray-700 border-l-4 border-gray-300 pl-(--spacing-lg) my-(--spacing-xl)">
          "Typography exists to honor content."
          <cite class="block font-normal text-base text-gray-500 mt-(--spacing-xs)">— Robert Bringhurst</cite>
        </blockquote>

        <h3 class="font-tektur text-lg font-semibold leading-tight mt-(--spacing-xl) mb-(--spacing-sm)">
          Practical Application
        </h3>
        <p class="font-inter text-base leading-relaxed">
          The principles outlined here are not rules to be followed blindly, but guidelines for making
          informed decisions. Every project has its own needs, and the skilled typographer adapts
          these principles to serve the content at hand.
        </p>
      </article>
    </section>

  </div>
@endsection
