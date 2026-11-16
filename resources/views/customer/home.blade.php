@extends('layouts.customer')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:52px; height:52px; border-radius:50%; background:#f9a8d4; color:#fff; display:flex; align-items:center; justify-content:center; font-size:24px; font-weight:800;">
            {{ strtoupper(substr($customer['name'], 0, 1)) }}
        </div>
        <div>
            <div style="font-size:13px; color:#6b7280;">Good morning,</div>
            <div style="font-size:19px; font-weight:800;">{{ $customer['name'] }}</div>
        </div>
    </div>
    <a href="{{ route('login') }}" style="width:42px; height:42px; border-radius:50%; background:#fff; border:1px solid #e5e7eb; display:flex; align-items:center; justify-content:center; text-decoration:none; font-size:18px;">↪</a>
</div>

<x-points-card :points="$customer['points']" />

<a href="{{ route('customer.scan') }}" style="display:flex; align-items:center; justify-content:center; gap:10px; background:#4A3326; color:#fff; padding:16px; border-radius:16px; text-decoration:none; font-weight:700; margin:20px 0; font-size:16px;">
    <span>📷</span> Scan QR to collect points
</a>

<h3 style="margin-bottom:14px;">Treats for you</h3>

<div style="display:flex; flex-direction:column; gap:12px;">
    @foreach($rewards as $reward)
        <x-reward-card :reward="$reward" :points="$customer['points']" />
    @endforeach
</div>
@endsection