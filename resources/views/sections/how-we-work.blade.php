@php($how = $page->section('how'))
<section id="how-we-work" class="section-pad">
    <div class="wrap">
        <p class="eyebrow mb-3 leading-[normal] text-teal font-normal text-[1rem]"><br></p>
        <h2 class="display mb-8 leading-[normal] text-black font-heading font-semibold text-[1.8125rem]">{{ $how['title'] }}</h2>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach ($page->items('how', 'steps') as $step)
                <article class="card p-7">
                    <span class="text-3xl text-[#168f98]" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="display mt-4 mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">{{ $step['title'] }}</h3>
                    <p class="body-copy leading-[normal] text-muted font-normal text-[1.0625rem]">{{ $step['text'] ?? '' }}</p>
                </article>
            @endforeach
        </div>
        @if (filled($how['notice']))
            <p class="mt-7 rounded-xl border-l-4 border-[#efc33a] p-5 bg-sand leading-[normal] text-umber font-normal text-[1rem]">{{ $how['notice'] }}</p>
        @endif
    </div>
</section>
