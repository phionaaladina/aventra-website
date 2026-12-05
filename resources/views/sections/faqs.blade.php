<section id="faqs" class="section-pad bg-mist">
    <div class="wrap max-w-4xl">
        <div class="faq">
            @foreach ($page->items('faqs', 'items') as $faq)
                <details>
                    <summary class="leading-[normal] text-ink font-normal text-[1rem]">{{ $faq['question'] }}</summary>
                    <p class="leading-[1.6] text-muted text-body">{!! nl2br(e($faq['answer'])) !!}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
