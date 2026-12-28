<div style="display:flex;flex-direction:column;gap:.75rem;max-height:20rem;overflow-y:auto">
    @if ($ticket->description)
        <p style="opacity:.8;white-space:pre-line">{{ $ticket->description }}</p>
    @endif

    @if ($ticket->attachment)
        @php($url = \Illuminate\Support\Facades\Storage::disk('local')->temporaryUrl($ticket->attachment, now()->addMinutes(10)))
        <a href="{{ $url }}" target="_blank" rel="noopener" style="display:block;flex-shrink:0">
            <img src="{{ $url }}" alt="Capture jointe" style="max-height:10rem;max-width:100%;border-radius:.5rem">
            <span style="font-size:.8rem;text-decoration:underline">Ouvrir la capture</span>
        </a>
    @endif

    @forelse ($comments as $comment)
        @if ($comment->automatic)
            <div style="font-size:.8rem;opacity:.65">
                {{ $comment->created_at->format('d/m/Y H:i') }} · {{ $comment->body }}
                @if ($comment->user) ({{ $comment->user->name }}) @endif
            </div>
        @else
            <div style="border-left:3px solid #f58f25;padding:.4rem .75rem">
                <div style="font-size:.8rem;opacity:.65">
                    <strong>{{ $comment->user?->name ?? 'Compte supprimé' }}</strong>
                    · {{ $comment->created_at->format('d/m/Y H:i') }}
                </div>
                <div style="white-space:pre-line">{{ $comment->body }}</div>
            </div>
        @endif
    @empty
        <p style="opacity:.65">Aucun échange pour le moment.</p>
    @endforelse
</div>
