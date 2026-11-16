@extends('layouts.customer')

@section('content')
<h2 style="text-align:center;">Scan QR Code</h2>
<p style="text-align:center; color:#6b7280;">Point your camera at the cashier's QR code</p>

<div style="background:#000; height:300px; border-radius:20px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:50px; margin:20px 0;">
    📷
</div>

<form action="{{ route('customer.scan.submit') }}" method="POST">
    @csrf
    <label>Or enter code manually:</label>
    <input type="text" name="code" placeholder="Enter QR code" style="width:100%; padding:14px; border-radius:12px; border:1px solid #e5e7eb; margin:10px 0; box-sizing:border-box;">
    <button style="width:100%; background:#4A3326; color:#fff; padding:14px; border:none; border-radius:12px; font-weight:700;">Collect Points</button>
</form>

<a href="{{ route('customer.home') }}" style="display:block; text-align:center; margin-top:15px; color:#6b7280;">Back to Home</a>
@endsection