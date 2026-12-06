@props(['text' => ''])

@php
  // Turn the admin's plain-text description into readable blocks:
  // "- item" lines become a list, "Heading :" lines become subheadings,
  // and "Note :" / "Catatan :" paragraphs become a highlighted notice.
  $blocks = [];
  $list = null;
  foreach (preg_split('/\r\n|\r|\n/', trim((string) $text)) as $raw) {
    $line = trim($raw);
    if ($line === '') { if ($list) { $blocks[] = ['type' => 'list', 'items' => $list]; $list = null; } continue; }
    if (preg_match('/^[-•*–]\s*(.+)$/u', $line, $m)) { $list[] = $m[1]; continue; }
    if ($list) { $blocks[] = ['type' => 'list', 'items' => $list]; $list = null; }
    if (preg_match('/^(note|catatan|nb)\s*:\s*(.*)$/iu', $line, $m)) { $blocks[] = ['type' => 'note', 'text' => $m[2]]; continue; }
    if (preg_match('/^(.{2,60}?)\s*:$/u', $line, $m)) { $blocks[] = ['type' => 'heading', 'text' => $m[1]]; continue; }
    $last = end($blocks);
    if ($last && $last['type'] === 'note') { $blocks[array_key_last($blocks)]['text'] .= ' '.$line; continue; }
    $blocks[] = ['type' => 'p', 'text' => $line];
  }
  if ($list) { $blocks[] = ['type' => 'list', 'items' => $list]; }
@endphp

<div {{ $attributes->merge(['class' => 'bb-desc']) }}>
  @foreach ($blocks as $block)
    @if ($block['type'] === 'list')
      <ul class="bb-checks">
        @foreach ($block['items'] as $item)
          <li>{{ $item }}</li>
        @endforeach
      </ul>
    @elseif ($block['type'] === 'heading')
      <h2 class="bb-desc__heading">{{ $block['text'] }}</h2>
    @elseif ($block['type'] === 'note')
      <div class="bb-note" role="note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 11v5M12 8h.01" /></svg>
        <p><strong>{{ __('Catatan') }}</strong> {{ $block['text'] }}</p>
      </div>
    @else
      <p>{{ $block['text'] }}</p>
    @endif
  @endforeach
</div>
