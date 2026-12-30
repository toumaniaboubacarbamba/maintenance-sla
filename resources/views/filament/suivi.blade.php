<div style="display:flex;flex-direction:column;gap:.75rem;max-height:22rem;overflow-y:auto">
    <div style="display:flex;flex-wrap:wrap;gap:.5rem 1.25rem;font-size:.82rem;padding:.6rem .75rem;border-radius:.5rem;background:rgba(8,57,8,.06)">
        @if ($ticket->client)
            <span><strong>Service :</strong> {{ $ticket->client->name }}</span>
        @endif
        <span><strong>Priorité :</strong> {{ $ticket->slaLevel?->name ?? 'En évaluation' }}</span>
        <span><strong>Délai de résolution :</strong> {{ $ticket->resolution_due_at ? $ticket->resolution_due_at->format('d/m/Y H:i') : 'En évaluation' }}</span>
        @if ($ticket->technician)
            <span><strong>Assigné à :</strong> {{ $ticket->technician->name }}</span>
        @endif
    </div>

    <div style="white-space:pre-line">{{ $ticket->title }}</div>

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
