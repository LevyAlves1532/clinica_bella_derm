@props([
    'question',
    'answer',
    'open' => false,
    'index' => 0,
])

<div class="border-b border-slate-300" data-faq-item>
    <button type="button" class="flex w-full items-center justify-between gap-4 py-4 text-left text-xs font-semibold text-primary sm:text-sm" data-faq-trigger aria-controls="faq-answer-{{ $index }}" aria-expanded="{{ $open ? 'true' : 'false' }}">
        <span>{{ $index + 1 }}. {{ $question }}</span>
        <span class="shrink-0 text-lg font-normal text-secondary" data-faq-icon aria-hidden="true">{{ $open ? '×' : '+' }}</span>
    </button>
    <div id="faq-answer-{{ $index }}" class="{{ $open ? '' : 'hidden' }} pb-4 text-xs leading-relaxed text-slate-600" data-faq-answer>
        {{ $answer }}
    </div>
</div>
