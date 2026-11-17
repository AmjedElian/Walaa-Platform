@props(['reward', 'points' => 0])

@php
    $canGet = $points >= $reward['cost'];
@endphp

<div style="background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:14px; display:flex; align-items:center; gap:12px;">
    <div style="width:52px; height:52px; border-radius:12px; background:{{ $reward['color'] ?? '#fef3c7' }}; display:flex; align-items:center; justify-content:center; font-size:26px; flex-shrink:0;">
        {{ $reward['icon'] ?? '🎁' }}
    </div>
    <div style="flex:1;">
        <div style="font-weight:800; font-size:15px;">{{ $reward['name'] }}</div>
        @if($canGet)
            <div style="font-size:13px; color:#6b7280;">{{ $reward['cost'] }} pts</div>
        @else
            <div style="font-size:13px; color:#6b7280;">{{ $reward['cost'] }} pts · {{ $reward['cost'] - $points }} more to go</div>
        @endif
    </div>
    @if($canGet)
        <a href="{{ route('customer.reward', $reward['id']) }}" style="background:#d9a06a; color:#fff; padding:9px 16px; border-radius:10px; text-decoration:none; font-weight:700; font-size:13px;">Get it</a>
    @else
        <span style="background:#e5e7eb; color:#6b7280; padding:9px 16px; border-radius:10px; font-weight:700; font-size:13px;">Locked</span>
    @endif
</div>