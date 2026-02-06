@php
    /** @var \App\Models\Playground $playground */
    $imgStyle = $imgStyle ?? 'width:80px;height:56px;object-fit:cover;border-radius:0.375rem;border:1px solid var(--color-border);';
@endphp
@if($playground->image ?? null)
    <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="{{ $imgStyle }}" />
@else
    <div style="width:80px;height:56px;background:var(--color-border);border-radius:0.375rem;display:flex;align-items:center;justify-content:center;font-size:0.65rem;color:var(--color-muted);">—</div>
@endif
