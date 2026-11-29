<section id="faqs" class="section-pad bg-mist">
    <div class="wrap max-w-4xl">
        <div class="faq">
            @foreach ($page->items('faqs', 'items') as $faq)
                <details>
                    <summary class="leading-[normal] text-ink font-normal text-[1rem]">{{ $faq['question'] }}</summary>
                    <p class="leading-[normal] text-muted font-normal text-[1rem]">{!! nl2br(e($faq['answer'])) !!}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
