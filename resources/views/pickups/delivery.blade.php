@if($pickup->status === 'ready_for_confirmation' && $pickup->expires_at)
<p>Confirm by {{ $pickup->expires_at->timezone('Asia/Dhaka')->format('d M Y, g:i A') }} (Dhaka).</p>
@endif
@foreach($pickup->attempts as $attempt)
<p class="small text-muted mb-1">{{ str($attempt->event)->headline() }} · {{ match($attempt->state) {
'accepted'=>'Email accepted by Resend.', 'failed'=>'Email could not be sent. Check your update here.',
'unknown'=>'Email delivery unconfirmed. Check your update here.', 'skipped'=>'In-app update only. Email was off.', default=>'Email pending. Your update is available here.'} }}</p>
@endforeach
