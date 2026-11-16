@props(['points' => 0])

<div style="background:linear-gradient(135deg, #4A3326, #7A5136); border-radius:30px; padding:24px; color:#fef3c7; position:relative; overflow:hidden;">
    <div style="font-size:14px; opacity:0.9;">Your points</div>
    <div style="font-size:66px; font-weight:800; line-height:1; margin:8px 0;">{{ $points }}</div>
    <div style="display:inline-flex; align-items:center; gap:6px; background:#facc15; color:#4A3326; padding:6px 12px; border-radius:20px; font-size:13px; font-weight:700;">
        ⭐ Up to 3 points per visit
    </div>
    <div style="position:absolute; left:20px; bottom:10px; font-size:80px; opacity:0.15;">☕</div>
</div>